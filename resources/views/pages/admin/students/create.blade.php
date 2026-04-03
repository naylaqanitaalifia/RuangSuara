@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb
        pageTitle="Tambah Siswa"
        :breadcrumbs="[
            ['label' => 'Siswa', 'url' => route('admin.students.index')],
            ['label' => 'Tambah Siswa', 'url' => route('admin.students.create')],
        ]"
    />

    <x-common.component-card>
        <form action="{{ route('admin.students.store') }}" method="POST" class="space-y-6">
            @csrf
            {{-- Nama Lengkap --}}
            <x-form.form-elements.input
                label="Nama Lengkap"
                name="name"
                placeholder="Masukkan nama lengkap"
            />

            {{-- Nama Pengguna --}}
            {{-- <x-form.form-elements.input
                label="Nama Pengguna"
                name="username"
                placeholder="Masukkan nama pengguna"
            /> --}}

            {{-- Email --}}
            {{-- <x-form.form-elements.input
                label="Email"
                name="email"
                placeholder="Masukkan email"
            /> --}}

            {{-- NIS --}}
            <x-form.form-elements.input
                label="NIS"
                name="nis"
                placeholder="Contoh: 1230...."
            />

            {{-- Rombel (Opsi) --}}
            <x-form.form-elements.select-inputs
                label="Rombel"
                name="rombel_id"
                :options="$rombels"
                id_field="id"
                label_field="name"
            />

            {{-- Rayon (Opsi) --}}
            <x-form.form-elements.select-inputs
                label="Rayon"
                name="rayon_id"
                :options="$rayons"
                id_field="id"
                label_field="name"
            />

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('admin.students.index') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                    Kembali
                </a>
                <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                    Simpan Siswa
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection
