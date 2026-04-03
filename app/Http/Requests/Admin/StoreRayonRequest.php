<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreRayonRequest extends FormRequest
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
            'name' => $this->name ? ucwords(strtolower(trim($this->name))) : null,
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
                'regex:/^[a-zA-Z]+\s[1-9][0-9]*$/',
                'unique:rayons,name',
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi!',
            'string' => ':attribute harus berupa teks yang valid.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'regex' => ':attribute memiliki format tidak sesuai. Contoh: Cibedug 1.',
            'unique' => ':attribute sudah terdaftar.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama rayon',
        ];
    }
}
