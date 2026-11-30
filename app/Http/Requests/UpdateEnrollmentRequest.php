<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('enrollments.edit', $this->route('enrollment'));
    }

    public function rules(): array
    {
        return [
            'status' => 'sometimes|required|in:active,completed,expired,cancelled,refunded',
            'expires_at' => 'nullable|date',
        ];
    }
}
