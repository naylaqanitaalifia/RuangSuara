<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreRombelRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // return auth()->check() && auth()->user()->role === 'admin';
        return true;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->name ? strtoupper(trim($this->name)) : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Z]+\s(X|XI|XII)-[1-9][0-9]*$/',
                'unique:rombels,name',
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi!',
            'string' => ':attribute harus berupa teks yang valid.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'regex' => ':attribute memiliki format tidak sesuai. Contoh: PPLG X-5.',
            'unique' => ':attribute ini sudah terdaftar.'
        ];
    }

    public function attributes(): array 
    {
        return [
            'name' => 'Nama rombel',
        ];
    }
}
