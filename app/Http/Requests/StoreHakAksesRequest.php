<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHakAksesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'NamaLevel' => 'required|string|max:255',
            'KodeFitur' => 'nullable|array',
            'ViewData' => 'nullable|array',
            'AddData' => 'nullable|array',
            'EditData' => 'nullable|array',
            'DeleteData' => 'nullable|array',
            'PrintData' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'NamaLevel.required' => 'Nama Level wajib diisi.',
            'NamaLevel.max' => 'Nama Level maksimal 255 karakter.',
        ];
    }
}
