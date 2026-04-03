<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class StoreAspirationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // return auth()->check() && auth()->user()->role === 'admin';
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
            'category_id' => [
                'required',
                'exists:categories,id'
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string'
            ],
            'location' => [
                'required',
                'string',
            ],
            'proof' => [
                'required',
                'array',
                'min:1',
            ],
            'proof.*' => [
                'image',
                'mimes:jpeg,png,jpg',
                'max:2048'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi!',
            'string' => ':attribute harus berupa teks yang valid.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'proof.*.max' => ':attribute tidak boleh lebih dari 2MB (2048KB)',
            'exists' => ':attribute yang dipilih tidak valid.',
            'mimes' => ':attribute harus berformat: jpeg, png, jpg.',
            'category_id.required' => 'Silakan pilih kategori.',
            'proof.*.image' => 'File yang diunggah harus berupa gambar (JPEG, PNG, JPG)'
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'Kategori',
            'title' => 'Judul aspirasi',
            'description' => 'Deskripsi',
            'location' => 'Lokasi',
            'proof' => 'Bukti foto',
            'proof.*' => 'Bukti foto'
        ];
    }
}
