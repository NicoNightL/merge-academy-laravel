<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('enrollments.create');
    }

    public function rules(): array
    {
        return [
            'track_id' => 'required|exists:tracks,id',
            'expires_at' => 'nullable|date|after:now',
        ];
    }
}
