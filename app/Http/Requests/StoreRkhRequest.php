<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRkhRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | DAPROK
            |--------------------------------------------------------------------------
            */

            'id_daprok' => [

                'required',
                'uuid',
                'exists:daprok_master,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | TUJUAN VISIT
            |--------------------------------------------------------------------------
            */

            'id_ref_tujuan_visit' => [

                'required',
                'uuid',
                'exists:ref_tujuan_visit,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | TANGGAL
            |--------------------------------------------------------------------------
            */

            'tanggal_rencana_pelaksanaan' => [

                'required',
                'date',
                'after_or_equal:today',
            ],

            /*
            |--------------------------------------------------------------------------
            | TARGET
            |--------------------------------------------------------------------------
            */

            'target_kunjungan' => [

                'nullable',
                'integer',
                'min:1',
            ],

            'target_output' => [

                'nullable',
                'string',
                'max:5000',
            ],

            /*
            |--------------------------------------------------------------------------
            | ESTIMASI
            |--------------------------------------------------------------------------
            */

            'estimasi_prospek' => [

                'nullable',
                'numeric',
                'min:0',
            ],

            'tipe_nilai_estimasi_prospek' => [

                'nullable',
                'string',
                'max:50',
            ],
        ];
    }
}