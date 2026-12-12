<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class ExportFinishedTicketsRequest extends FormRequest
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
            'tanggal' => ['nullable', 'date'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (blank($this->input('tanggal')) && blank($this->input('dari')) && blank($this->input('sampai'))) {
                    $validator->errors()->add('tanggal', 'Pilih tanggal, atau isi rentang tanggal.');

                    return;
                }

                if (filled($this->input('tanggal')) && (filled($this->input('dari')) || filled($this->input('sampai')))) {
                    $validator->errors()->add('tanggal', 'Pilih salah satu: satu tanggal, atau rentang dari–sampai.');
                }

                if (blank($this->input('dari')) !== blank($this->input('sampai'))) {
                    $validator->errors()->add('dari', 'Isi kedua tanggal (dari dan sampai) untuk export rentang.');
                }
            },
        ];
    }

    /**
     * Rentang tanggal selesai yang sudah tervalidasi.
     *
     * @return array{from: Carbon, to: Carbon, label: string, slug: string}
     */
    public function range(): array
    {
        $tanggal = $this->validated('tanggal');
        $dari = $this->validated('dari');
        $sampai = $this->validated('sampai');

        if (filled($tanggal)) {
            $from = Carbon::parse($tanggal)->startOfDay();

            return [
                'from' => $from,
                'to' => $from->copy(),
                'label' => $from->locale('id')->translatedFormat('d F Y'),
                'slug' => $from->format('Y-m-d'),
            ];
        }

        $from = Carbon::parse($dari ?? $sampai)->startOfDay();
        $to = Carbon::parse($sampai ?? $dari)->startOfDay();

        return [
            'from' => $from,
            'to' => $to,
            'label' => $from->locale('id')->translatedFormat('d F Y').' s/d '.$to->locale('id')->translatedFormat('d F Y'),
            'slug' => $from->format('Y-m-d').'_sd_'.$to->format('Y-m-d'),
        ];
    }
}
