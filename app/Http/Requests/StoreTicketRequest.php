<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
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
        $ticketId = $this->route('ticket')?->id;

        return [
            'nomor' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('tickets', 'nomor')->ignore($ticketId),
            ],
            'modul' => ['required', 'string', 'max:100'],
            'halaman_menu' => ['required', 'string', 'max:255'],
            'metode' => ['nullable', 'string', 'max:255'],
            'judul' => ['required', 'string', 'max:255'],
            'kondisi_sekarang' => ['nullable', 'string'],
            'hasil_diharapkan' => ['nullable', 'string'],
            'hasil_validasi' => ['nullable', 'string'],
            'prioritas' => ['required', Rule::in(TicketPriority::values())],
            'status' => ['required', Rule::in(TicketStatus::values())],
            'pic' => ['nullable', 'string', 'max:255'],
            'tanggal_diminta' => ['nullable', 'date'],
            'catatan_diminta' => ['nullable', 'string', 'max:255'],
            'selesai_dikerjakan' => ['nullable', 'date'],
            'diverifikasi_tanggal' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nomor.unique' => 'Nomor ticket sudah dipakai.',
            'judul.required' => 'Judul ticket wajib diisi.',
        ];
    }
}
