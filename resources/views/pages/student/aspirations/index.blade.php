@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <x-common.page-breadcrumb
                pageTitle="Aspirasi"
                subtitle="Daftar semua laporan yang pernah kamu kirim"
                :breadcrumbs="[
                    ['label' => 'Aspirasi', 'url' => route('student.aspirations.index')]
                ]"
            />

            <a href="{{ route('student.aspirations.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Buat Aspirasi
            </a>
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
                @forelse ($aspirations as $aspiration)
                    <x-dashboard.aspiration-card
                        :id="$aspiration->id"
                        :status="$aspiration->status"
                        :title="$aspiration->title"
                        :location="$aspiration->location"
                        :category="$aspiration->category->name"
                        :date="$aspiration->created_at->format('d M Y')"
                        :proof="$aspiration->proof"
                        :description="$aspiration->description"
                        :feedback="$aspiration->feedback ?? null"
                    />
                @empty
                    <div class="col-span-3 flex flex-col items-center justify-center py-24 text-center">
                        <div class="text-6xl mb-4">📭</div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Belum ada laporan nih!</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 max-w-xs mb-6">
                            Kamu belum pernah bikin aspirasi. Kalau ada fasilitas sekolah yang rusak, yuk laporin sekarang!
                        </p>
                        <a href="{{ route('student.aspirations.create') }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            Buat Aspirasi Pertamamu
                        </a>
                    </div>
                @endforelse
            </div>
        {{-- </x-common.component-card> --}}


        {{-- Pagination --}}
        {{-- <x-ui.pagination></x-ui.pagination> --}}
    </div>
@endsection
