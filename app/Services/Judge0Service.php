<?php

namespace App\Services;

use App\Models\Learning\Submission;
use App\Models\Learning\SubmissionTestResult;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class Judge0Service
{
    protected string $baseUrl;

    protected ?string $apiKey;

    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('judge0.base_url', 'https://api.judge0.com'), '/');
        $this->apiKey = config('judge0.api_key');
        $this->timeout = config('judge0.timeout', 30);
    }

    public function submit(Submission $submission): array
    {
        $codeTask = $submission->codeTask;
        $language = $submission->language;

        $payload = [
            'source_code' => $submission->code,
            'language_id' => $language->judge0_id,
            'stdin' => '',
            'expected_output' => '',
            'cpu_time_limit' => $codeTask->time_limit,
            'memory_limit' => $codeTask->memory_limit * 1024, // Convert MB to KB
            'wall_time_limit' => $codeTask->time_limit * 2,
            'max_processes_and_or_threads' => 10,
            'enable_per_process_and_thread_time_limit' => false,
            'enable_per_process_and_thread_memory_limit' => false,
            'max_file_size' => 1024,
        ];

        $response = $this->post('/submissions', $payload);

        if (! $response->successful()) {
            throw new \Exception('Judge0 submission failed: '.$response->body());
        }

        $data = $response->json();
        $token = $data['token'] ?? null;

        if (! $token) {
            throw new \Exception('No token returned from Judge0');
        }

        $submission->update([
            'status' => 'running',
            'judge0_token' => $token,
        ]);

        return ['token' => $token];
    }

    public function getResult(string $token): array
    {
        $response = $this->get("/submissions/$token?fields=*");

        if (! $response->successful()) {
            throw new \Exception('Failed to get result from Judge0');
        }

        return $response->json();
    }

    public function waitForResult(string $token, int $maxAttempts = 30, int $interval = 1): array
    {
        for ($i = 0; $i < $maxAttempts; $i++) {
            $result = $this->getResult($token);

            $statusId = $result['status']['id'] ?? 0;

            // Status: 1=In Queue, 2=Processing, 3=Accepted, 4=Wrong Answer, 5=Time Limit Exceeded, 6=Compilation Error, 7=Runtime Error (SIGSEGV), 8=Runtime Error (SIGXFSZ), 9=Runtime Error (SIGFPE), 10=Runtime Error (SIGABRT), 11=Runtime Error (NZEC), 12=Runtime Error (Other), 13=Internal Error, 14=Exec Format Error
            if ($statusId >= 3) {
                return $result;
            }

            sleep($interval);
        }

        throw new \Exception('Timeout waiting for Judge0 result');
    }

    public function runSubmission(Submission $submission): void
    {
        $this->submit($submission);

        $result = $this->waitForResult($submission->judge0_token);

        $this->processResult($submission, $result);
    }

    protected function processResult(Submission $submission, array $result): void
    {
        $statusId = $result['status']['id'] ?? 0;
        $statusMap = [
            1 => 'pending',
            2 => 'running',
            3 => 'completed',
            4 => 'completed', // Wrong Answer
            5 => 'timeout',
            6 => 'compilation_error',
            7 => 'error',
            8 => 'error',
            9 => 'error',
            10 => 'error',
            11 => 'error',
            12 => 'error',
            13 => 'error',
            14 => 'error',
        ];

        $submission->update([
            'status' => $statusMap[$statusId] ?? 'error',
            'score' => $this->calculateScore($submission, $result),
            'execution_time' => $result['time'] ?? 0,
            'memory_used' => isset($result['memory']) ? round($result['memory'] / 1024, 2) : 0, // Convert KB to MB
            'stdout' => $result['stdout'] ?? null,
            'stderr' => $result['stderr'] ?? null,
            'error_message' => $result['compile_output'] ?? $result['message'] ?? null,
            'completed_at' => now(),
        ]);

        // Process test results if available
        $this->processTestResults($submission, $result);
    }

    protected function calculateScore(Submission $submission, array $result): int
    {
        $codeTask = $submission->codeTask;

        // If there are hidden tests, we need to run them separately
        // For now, use a simple scoring based on status
        $statusId = $result['status']['id'] ?? 0;

        if ($statusId === 3) {
            return 100; // All tests passed
        }

        return 0;
    }

    protected function processTestResults(Submission $submission, array $result): void
    {
        // This would require running each test case separately through Judge0
        // For now, we'll create a basic test result
        $codeTask = $submission->codeTask;

        foreach ($codeTask->tests as $test) {
            $testPayload = [
                'source_code' => $submission->code,
                'language_id' => $submission->language->judge0_id,
                'stdin' => $test->input,
                'expected_output' => $test->expected_output,
                'cpu_time_limit' => $test->time_limit ?? $codeTask->time_limit,
                'memory_limit' => ($test->memory_limit ?? $codeTask->memory_limit) * 1024,
            ];

            try {
                $response = $this->post('/submissions', $testPayload);
                $data = $response->json();
                $token = $data['token'] ?? null;

                if ($token) {
                    $testResult = $this->waitForResult($token, 10, 1);
                    $statusId = $testResult['status']['id'] ?? 0;

                    SubmissionTestResult::create([
                        'submission_id' => $submission->id,
                        'test_case_id' => $test->id,
                        'status' => $this->mapStatus($statusId),
                        'score' => $statusId === 3 ? $test->score : 0,
                        'execution_time' => $testResult['time'] ?? 0,
                        'memory_used' => isset($testResult['memory']) ? round($testResult['memory'] / 1024, 2) : 0,
                        'stdout' => $testResult['stdout'] ?? null,
                        'stderr' => $testResult['stderr'] ?? null,
                    ]);
                }
            } catch (\Exception $e) {
                SubmissionTestResult::create([
                    'submission_id' => $submission->id,
                    'test_case_id' => $test->id,
                    'status' => 'error',
                    'score' => 0,
                    'error_message' => $e->getMessage(),
                ]);
            }
        }
    }

    protected function mapStatus(int $statusId): string
    {
        return match ($statusId) {
            1 => 'pending',
            2 => 'running',
            3 => 'passed',
            4 => 'failed',
            5 => 'timeout',
            6 => 'compilation_error',
            7, 8, 9, 10, 11, 12 => 'error',
            13, 14 => 'error',
            default => 'error',
        };
    }

    public function getLanguages(): array
    {
        $response = $this->get('/languages');

        if (! $response->successful()) {
            throw new \Exception('Failed to get languages from Judge0');
        }

        return $response->json();
    }

    protected function post(string $endpoint, array $data): Response
    {
        return Http::timeout($this->timeout)
            ->withHeaders($this->getHeaders())
            ->post("$this->baseUrl$endpoint", $data);
    }

    protected function get(string $endpoint): Response
    {
        return Http::timeout($this->timeout)
            ->withHeaders($this->getHeaders())
            ->get("$this->baseUrl$endpoint");
    }

    protected function getHeaders(): array
    {
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        if ($this->apiKey) {
            $headers['Authorization'] = "Bearer $this->apiKey";
        }

        return $headers;
    }
}
