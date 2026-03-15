@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-common.page-breadcrumb 
        pageTitle="Tambah Aspirasi" 
        subtitle="Laporkan kendala fasilitas yang kamu temukan di lingkungan sekolah." 
        :breadcrumbs="[
            ['label' => 'Aspirasi', 'url' => route('aspirations')],
            ['label' => 'Tambah Aspirasi', 'url' => route('aspirations')],
        ]" 
    />

    <x-common.component-card>
        <form action="#" method="POST" class="space-y-6">
            @csrf
            
            <x-form.form-elements.input 
                label="Judul" 
                name="title" 
                placeholder="Masukkan judul aspirasi" 
                required 
            />

            <x-form.form-elements.text-area-inputs 
                label="Deskripsi" 
                name="description" 
                placeholder="Masukkan desksripsi aspirasi" 
                required 
            />

            <x-form.form-elements.select-inputs 
                label="Kategori" 
                name="category"
                :options="[
                    (object)['id' => 'PPLG X-1', 'name' => 'PPLG X-1'],
                    (object)['id' => 'PPLG X-2', 'name' => 'PPLG X-2'],
                    (object)['id' => 'DKV X-1', 'name' => 'DKV X-1']
                ]"
                id_field="id"
                label_field="name"
            />

            {{-- <x-form.form-elements.select-inputs 
                label="Rombel" 
                name="rombel"
                :options="[
                    (object)['id' => 'PPLG X-1', 'name' => 'PPLG X-1'],
                    (object)['id' => 'PPLG X-2', 'name' => 'PPLG X-2'],
                    (object)['id' => 'DKV X-1', 'name' => 'DKV X-1']
                ]"
                id_field="id"
                label_field="name"
            />

            <x-form.form-elements.select-inputs 
                label="Rayon" 
                name="rayon"
                :options="[
                    (object)['id' => 'PPLG X-1', 'name' => 'Cibedug 1'],
                    (object)['id' => 'PPLG X-2', 'name' => 'Cisarua 2'],
                    (object)['id' => 'DKV X-1', 'name' => 'Cicurug 3']
                ]"
                id_field="id"
                label_field="name"
            /> --}}

            <x-form.form-elements.image-inputs 
                label="Bukti"
            />

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('categories') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                    Kembali
                </a>
                <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                    Simpan Aspirasi
                </button>
            </div>
        </form>
    </x-common.component-card>
</div>
@endsection