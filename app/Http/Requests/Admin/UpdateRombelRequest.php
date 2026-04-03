<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRombelRequest extends FormRequest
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
                Rule::unique('rombels', 'name')->ignore($this->route('rombel'))
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => ':attribute wajib diisi!',
            'name.string' => ':attribute harus berupa teks yang valid.',
            'name.max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'name.regex' => ':attribute memiliki format tidak sesuai. Contoh: PPLG X-5.',
            'name.unique' => ':attribute sudah terdaftar.'
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Nama rombel'
        ];
    }
}
