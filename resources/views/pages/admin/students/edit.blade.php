@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb 
        pageTitle="Edit Student"
        :breadcrumbs="[
            ['label' => 'Students', 'url' => route('students')],
            ['label' => 'Edit Student', 'url' => route('student.edit')],
        ]"
    />

    <x-common.component-card>
        <form action="#" method="POST" class="space-y-6">
            @csrf
            <x-form.form-elements.input 
                label="Full Name" 
                name="name" 
                placeholder="Input full name" 
                required 
            />

            {{-- NIS --}}
            <x-form.form-elements.input 
                label="NIS" 
                name="nis" 
                placeholder="e.g., 1230...." 
                required 
            />

            {{-- Rombel (Select) --}}
            <x-form.form-elements.select-inputs 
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

            {{-- Rayon (Select) --}}
            <x-form.form-elements.select-inputs 
                label="Rayon" 
                name="rayon"
                :options="[
                    (object)['id' => 'Cicurug 1', 'name' => 'Cicurug 1'],
                    (object)['id' => 'Cisarua 2', 'name' => 'Cisarua 2'],
                    (object)['id' => 'Cibedug 3', 'name' => 'Cibedug 3']
                ]"
                id_field="id"
                label_field="name"
            />

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('students') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                    Kembali
                </a>
                <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                    Save Changes
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection
