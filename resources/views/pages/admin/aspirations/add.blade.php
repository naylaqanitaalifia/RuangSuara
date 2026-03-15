@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Add User" />

    <x-common.component-card>
        <form action="#" method="POST" class="space-y-6">
            @csrf
            <x-form.form-elements.input 
                label="Nama Lengkap" 
                name="name" 
                placeholder="Masukkan nama lengkap" 
                required 
            />

            {{-- NIS --}}
            <x-form.form-elements.input 
                label="NIS" 
                name="nis" 
                placeholder="Contoh: 1220xxxx" 
                required 
            />

            {{-- Rombel (Select) --}}
            <x-form.form-elements.select-inputs label="Rombel" name="rombel">
                <option value="">Pilih Rombel</option>
                <option value="PPLG X-1">PPLG X-1</option>
                <option value="PPLG X-2">PPLG X-2</option>
                {{-- Tambahkan rombel lainnya --}}
            </x-form.form-elements.select-inputs>

            {{-- Rayon (Select) --}}
            <x-form.form-elements.select-inputs label="Rayon" name="rayon">
                <option value="">Pilih Rayon</option>
                <option value="Ciawi 1">Ciawi 1</option>
                <option value="Ciawi 2">Ciawi 2</option>
                {{-- Tambahkan rayon lainnya --}}
            </x-form.form-elements.select-inputs>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('students') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-1.5 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                    Batal
                </a>
                <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-5 py-1.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection
