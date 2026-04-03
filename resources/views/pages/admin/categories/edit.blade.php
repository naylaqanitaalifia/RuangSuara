@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb
        pageTitle="Edit Kategori"
        :breadcrumbs="[
            ['label' => 'Kategori', 'url' => route('admin.categories.index')],
            ['label' => 'Edit Kategori', 'url' => route('admin.categories.edit', $category)],
        ]"
    />

    <x-common.component-card>
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <x-form.form-elements.input
                label="Nama Kategori"
                name="name"
                placeholder="Masukkan nama kategori"
                :value="$category->name"
                {{-- required --}}
            />

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('admin.categories.index') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                    Kembali
                </a>
                <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection
