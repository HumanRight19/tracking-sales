<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLkhRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // nanti kita pakai policy
    }

    public function rules(): array
    {
        return [
            'id_rkh' => 'required|uuid|exists:rkh,id',
            'jenis_aktivitas' => 'required|in:visit,fu',
            'kategori' => 'required|in:hot,warm,cold',

            'foto' => 'required|image|max:5120',

            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'akurasi_gps' => 'nullable|numeric',

            'id_ref_tindak_lanjut_pipeline' => 'nullable|uuid',
            'tanggal_follow_up' => 'nullable|date',

            'tindak_lanjut' => 'nullable|in:follow_up,closing,reject',
            'alasan_penolakan' => 'nullable|string',
        ];
    }
}