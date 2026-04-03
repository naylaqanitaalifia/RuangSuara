<?php

namespace App\Http\Requests\Admin;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // reutrn auth()->check() && auth()->user()->role === 'admin';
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
        $student = Student::find($this->route('id'));
        $userId = $student ? $student->user_id : null;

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
                Rule::unique('users', 'username')->ignore($userId)
            ],
            'email' => [
                // 'required',
                'email',
                Rule::unique('users', 'email')->ignore($userId)
            ],
            'password' => [
                'nullable',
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
                Rule::unique('students', 'nis')->ignore($this->route('student'))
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
            'min' => ':attribute minimal harus berupa angka dan :min karakter.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'digits' => ':attribute harus :digits karakter.',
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
