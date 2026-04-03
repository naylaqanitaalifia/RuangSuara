<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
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
            // 'username' => $this->username ? strtolower(trim($this->username)) : null,
            // 'email' => $this->email ? strtolower(trim($this->email)) : null,
            'nis' => $this->nis ? trim($this->nis) : null,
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
            ],
            'username' => [
                // 'required',
                'string',
                'max:255',
                'unique:users,username',
            ],
            'email' => [
                // 'required',
                'email',
                'unique:users,email',
            ],
            'password' => [
                // 'required',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'confirmed'
            ],

            'nis' => [
                'required',
                'string',
                'digits:8',
                'unique:students,nis',
            ],
            'rombel_id' => [
                'required',
                'exists:rombels,id'
            ],
            'rayon_id' => [
                'required',
                'exists:rayons,id'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi!',
            'string' => ':attribute harus berupa teks yang valid.',
            'email' => 'Format email tidak valid.',
            'min' => ':attribute minimal harus :min karakter.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'digits' => ':attribute harus berupa angka dan :digits karakter.',
            'unique' => ':attribute sudah digunakan.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'confirmed' => 'Konfirmasi password tidak cocok.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, dan angka.',
            'rombel_id.required' => 'Silakan pilih rombel!',
            'rayon_id.required' => 'Silakan pilih rayon!',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama lengkap',
            'username' => 'Username',
            'email' => 'Email',
            'password' => 'Password',
            'nis' => 'NIS',
            'rombel_id' => 'Rombel',
            'rayon_id' => 'Rayon',
        ];
    }
}
