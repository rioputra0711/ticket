<?php

namespace App\Http\Requests;

use App\Enums\VerificationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tanggal_cek' => ['nullable', 'date'],
            'dicek_oleh' => ['nullable', 'string', 'max:255'],
            'masalah' => ['nullable', 'string'],
            'langkah_uji' => ['nullable', 'string'],
            'hasil' => ['nullable', 'string'],
            'ada_bukti' => ['boolean'],
            'status_bukti' => ['required', Rule::in(VerificationStatus::values())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status_bukti.required' => 'Status bukti wajib dipilih.',
        ];
    }
}
