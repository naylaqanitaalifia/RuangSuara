<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAspirationResponseRequest extends FormRequest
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
            'status' => [
                'required',
                'in:Menunggu,Proses,Selesai'
            ],
            'feedback' => [
                'required',
                'string',
                'min:10'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi!',
            'in' => ':attribute harus salah satu dari berikut: Menunggu, Proses, Selesai.',
            'string' => ':attribute harus berupa teks yang valid.',
            'min' => ':attribute terlalu pendek (minimal :min karakter).',
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'Status',
            'feedback' => 'Tanggapan'
        ];
    }
}
