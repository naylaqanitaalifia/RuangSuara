@extends('layouts.app')

@section('content')
@php
    $aspirations = [
        [
            'status' => 'Selesai', 
            'title' => 'AC Bocor & Panas', 
            'location' => 'Lab Komputer 2', 
            'date' => '1 Maret 2026', 
            'image' => 'https://images.unsplash.com/photo-1595844730298-b960ff98fee0?auto=format&fit=crop&w=800&q=80', 
            'description' => 'AC mengeluarkan air dan suhu tetap panas meski sudah diatur ke suhu rendah.', 
            'feedback' => 'AC sudah diperbaiki oleh tim sarana.'
        ],
        [
            'status' => 'Diproses', 
            'title' => 'Lampu Kelas Mati', 
            'location' => 'Kelas XI PPLG 1', 
            'date' => '27 Februari 2026', 
            'image' => 'https://images.unsplash.com/photo-1581092583537-20d51b4b4f1b?auto=format&fit=crop&w=800&q=80', 
            'description' => 'Lampu di bagian belakang kelas tidak menyala sehingga agak gelap saat belajar.', 
            'feedback' => null
        ],
    ];
@endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <x-common.page-breadcrumb 
                pageTitle="Aspirasi" 
                subtitle="Daftar semua laporan yang pernah kamu kirim" 
                :breadcrumbs="[
                    ['label' => 'Aspirasi', 'url' => route('aspirations')]
                ]" 
            />

            <x-ui.button2 
                variant="primary" 
                size="sm" 
                class=""
            >
                @section('startIcon')
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                @endsection
                Buat Aspirasi
            </x-ui.button2>
        </div>


        {{-- <x-common.component-card> --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                {{-- <div class="flex gap-2">
                    <button class="px-4 py-2 text-sm rounded-lg bg-brand-500 text-white font-semibold">
                        Semua
                    </button>

                    <button class="px-4 py-2 text-sm rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        Diproses
                    </button>

                    <button class="px-4 py-2 text-sm rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        Selesai
                    </button>
                </div> --}}

                <nav class="flex gap-6">
                    <a href="#" class="pb-2 border-b-2 border-brand-500 font-semibold text-brand-600">Semua</a>
                    <a href="#" class="pb-2 text-gray-500 hover:text-gray-800">Diproses</a>
                    <a href="#" class="pb-2 text-gray-500 hover:text-gray-800">Selesai</a>
                </nav>
                
                <x-ui.search-bar></x-ui.search-bar>

            </div>


            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($aspirations as $aspiration)
                    <x-dashboard.aspiration-card
                        :status="$aspiration['status']"
                        :title="$aspiration['title']"
                        :location="$aspiration['location']"
                        :date="$aspiration['date']"
                        :image="$aspiration['image']"
                        :description="$aspiration['description']"
                        :feedback="$aspiration['feedback'] ?? null" 
                    />
                @endforeach
            </div>
        {{-- </x-common.component-card> --}}


        {{-- Pagination --}}
        {{-- <x-ui.pagination></x-ui.pagination> --}}
    </div>
@endsection