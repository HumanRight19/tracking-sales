<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLkhRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->canSubmitLkh();
    }

    public function rules(): array
    {
        return [

            /*
            |------------------------------------------------------------------
            | RKH
            |------------------------------------------------------------------
            */

            'id_rkh' => [

                'required',
                'uuid',
                'exists:rkh,id',
            ],

            /*
            |------------------------------------------------------------------
            | LKH CATEGORY
            |------------------------------------------------------------------
            */

            'id_ref_kategori_lkh' => [

                'required',
                'uuid',
                'exists:ref_kategori_lkh,id',
            ],

            /*
            |------------------------------------------------------------------
            | VISIT RESULT
            |------------------------------------------------------------------
            */

            'hasil_kunjungan' => [

                'required',
                'string',
                'max:5000',
            ],

            /*
            |------------------------------------------------------------------
            | BUSINESS METRICS
            |------------------------------------------------------------------
            */

            'jumlah_prospek' => [

                'nullable',
                'integer',
                'min:0',
            ],

            'estimasi_booking_rp' => [

                'nullable',
                'numeric',
                'min:0',
            ],

            /*
            |------------------------------------------------------------------
            | GPS
            |------------------------------------------------------------------
            */

            'latitude' => [

                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [

                'required',
                'numeric',
                'between:-180,180',
            ],

            'akurasi_gps_meter' => [

                'nullable',
                'numeric',
                'min:0',
            ],

            'is_mock_location' => [

                'nullable',
                'boolean',
            ],

            /*
            |------------------------------------------------------------------
            | DEVICE
            |------------------------------------------------------------------
            */

            'device_platform' => [

                'nullable',
                'string',
                'max:100',
            ],

            'device_model' => [

                'nullable',
                'string',
                'max:255',
            ],

            /*
            |------------------------------------------------------------------
            | PIPELINE (HOT / WARM)
            |------------------------------------------------------------------
            */

            'id_ref_tindak_lanjut_pipeline' => [

                'nullable',
                'uuid',
                'exists:ref_tindak_lanjut_proses_pipeline,id',
            ],

            /*
            digunakan saat membuat child RKH
            */

            'id_ref_tujuan_visit' => [

                'nullable',
                'uuid',
                'exists:ref_tujuan_visit,id',
            ],

            'tanggal_follow_up' => [

                'nullable',
                'date',
                'after_or_equal:today',
            ],

            /*
            |------------------------------------------------------------------
            | COLD
            |------------------------------------------------------------------
            */

            'tindak_lanjut_fu_ulang' => [

                'nullable',
                'in:fu_ulang,reject,closing',
            ],

            'alasan_penolakan' => [

                'nullable',
                'string',
                'max:2000',
            ],

            /*
            |------------------------------------------------------------------
            | EVIDENCE
            |------------------------------------------------------------------
            |
            | Satu LKH bisa memiliki banyak bukti kunjungan.
            |
            */

            'foto' => [

                'required',
                'array',
                'min:1',
            ],

            'foto.*' => [

                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [

            /*
            |------------------------------------------------------------------
            | GPS
            |------------------------------------------------------------------
            */

            'latitude.between'
            => 'Latitude tidak valid.',

            'longitude.between'
            => 'Longitude tidak valid.',

            /*
            |------------------------------------------------------------------
            | PHOTO
            |------------------------------------------------------------------
            */

            'foto.required'
            => 'Minimal satu foto wajib diunggah.',

            'foto.array'
            => 'Format foto tidak valid.',

            'foto.min'
            => 'Minimal satu foto wajib diunggah.',

            'foto.*.required'
            => 'Foto wajib diunggah.',

            'foto.*.image'
            => 'File harus berupa gambar.',

            'foto.*.mimes'
            => 'Format gambar harus jpg, jpeg, png, atau webp.',

            'foto.*.max'
            => 'Ukuran gambar maksimal 5 MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([

            'latitude'
            => $this->latitude !== null
                ? (float) $this->latitude
                : null,

            'longitude'
            => $this->longitude !== null
                ? (float) $this->longitude
                : null,

            'akurasi_gps_meter'
            => $this->akurasi_gps_meter !== null
                ? (float) $this->akurasi_gps_meter
                : null,
        ]);
    }
}
