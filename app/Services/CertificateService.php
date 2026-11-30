<?php

namespace App\Services;

use App\Models\Learning\Enrollment;
use App\Models\Service\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class CertificateService
{
    public function generateForEnrollment(Enrollment $enrollment): ?Certificate
    {
        if ($enrollment->status !== 'completed') {
            return null;
        }

        $existing = Certificate::where('user_id', $enrollment->user_id)
            ->where('track_id', $enrollment->track_id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $verificationCode = $this->generateVerificationCode();

        $snapshot = [
            'user' => [
                'name' => $enrollment->user->name,
                'email' => $enrollment->user->email,
            ],
            'track' => [
                'title' => $enrollment->track->title,
                'slug' => $enrollment->track->slug,
                'estimated_hours' => $enrollment->track->estimated_hours,
            ],
            'enrollment' => [
                'completed_at' => $enrollment->completed_at?->toISOString(),
                'progress' => $enrollment->progress,
            ],
            'issued_at' => now()->toISOString(),
            'certificate_number' => $this->generateCertificateNumber(),
        ];

        $certificate = Certificate::create([
            'user_id' => $enrollment->user_id,
            'track_id' => $enrollment->track_id,
            'number' => $snapshot['certificate_number'],
            'status' => 'active',
            'issued_at' => now(),
            'verification_code' => $verificationCode,
            'snapshot' => $snapshot,
        ]);

        // Generate PDF asynchronously
        $this->generatePdf($certificate);

        return $certificate;
    }

    public function generatePdf(Certificate $certificate): void
    {
        $html = view('certificates.template', [
            'certificate' => $certificate,
            'user' => $certificate->user,
            'track' => $certificate->track,
        ])->render();

        $pdf = Pdf::loadHTML($html)->setPaper('a4', 'landscape');

        $path = "certificates/{$certificate->verification_code}.pdf";
        $pdf->save(storage_path("app/public/$path"));

        $certificate->update(['pdf_path' => $path]);
    }

    public function verify(string $verificationCode): ?Certificate
    {
        return Certificate::where('verification_code', $verificationCode)->first();
    }

    public function revoke(Certificate $certificate, ?string $reason = null): void
    {
        $certificate->update([
            'status' => 'revoked',
            'revoked_at' => now(),
            'revoke_reason' => $reason,
        ]);
    }

    public function reissue(Certificate $certificate): Certificate
    {
        $certificate->update([
            'status' => 'active',
            'revoked_at' => null,
            'revoke_reason' => null,
            'verification_code' => $this->generateVerificationCode(),
            'issued_at' => now(),
        ]);

        $this->generatePdf($certificate);

        return $certificate->fresh();
    }

    protected function generateVerificationCode(): string
    {
        do {
            $code = 'MCA-'.Str::upper(Str::random(12));
        } while (Certificate::where('verification_code', $code)->exists());

        return $code;
    }

    protected function generateCertificateNumber(): string
    {
        $year = now()->year;
        $count = Certificate::whereYear('created_at', $year)->count() + 1;

        return "MCA-{$year}-".str_pad($count, 6, '0', STR_PAD_LEFT);
    }

    public function getCertificateStats(): array
    {
        return [
            'total' => Certificate::count(),
            'active' => Certificate::where('status', 'active')->count(),
            'revoked' => Certificate::where('status', 'revoked')->count(),
            'this_month' => Certificate::whereMonth('created_at', now()->month)->count(),
        ];
    }
}
