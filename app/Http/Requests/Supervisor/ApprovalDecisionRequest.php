<?php

namespace App\Http\Requests\Supervisor;

use Illuminate\Foundation\Http\FormRequest;

class ApprovalDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'note' => [

                'nullable',

                'string',

                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [

            'note.string'
            => 'Catatan harus berupa teks.',

            'note.max'
            => 'Catatan maksimal 1000 karakter.',
        ];
    }
}