@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-12">

    {{-- 1. Hero Section: Bento Style --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 relative overflow-hidden bg-gradient-to-br from-brand-600 via-brand-500 to-orange-400 rounded-2xl shadow-sm p-10 md:p-14 text-white group">
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all duration-700"></div>
            <div class="absolute -left-10 -bottom-10 w-48 h-48 bg-black/5 rounded-full blur-2xl"></div>

            <div class="relative z-10 space-y-6">
                <h1 class="text-4xl md:text-6xl font-bold leading-[1.1] tracking-tighter">
                    Siap Beraksi, <br>
                    <span class="text-brand-100">Nayla Qanita Alifia?</span>
                </h1>

                <p class="max-w-md text-brand-50/80 text-lg font-medium leading-relaxed">
                    Satu laporan darimu sangat berarti bagi kenyamanan belajar kita semua. Yuk, buat sekolah kita jadi lebih keren!
                </p>

                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="{{ route('student.aspirations.create') }}" class="px-6 py-4 bg-white text-brand-600 rounded-2xl font-bold shadow-md hover:scale-105 active:scale-95 transition-all duration-300 flex items-center gap-3">
                        {{-- <div class="p-1 bg-brand-100 rounded-lg"> --}}
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                        {{-- </div> --}}
                        Buat Aspirasi
                    </a>
                    <button class="px-6 py-4 bg-brand-300/30 backdrop-blur-md text-white border border-white/20 rounded-2xl font-bold hover:bg-brand-300/40 transition-all duration-300">
                        Pelajari Panduan
                    </button>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden p-6 rounded-2xl bg-white dark:bg-gray-900 text-brand-500 shadow-sm">
            <div class="absolute -right-4 -top-4 opacity-10 text-brand-500">
                <svg width="160" height="120" fill="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <div class="relative space-y-4 mb-4">
                <h3 class="font-bold text-lg">Ringkasan Laporanmu</h3>
                <div class="h-1 w-10 bg-brand-500 rounded-full"></div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-4 bg-brand-50 dark:bg-brand-500/5 rounded-2xl border border-brand-100/50 dark:border-brand-500/10">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="text-sm font-medium text-brand-400">Total Laporan</span>
                        </div>
                        {{-- <span class="text-xl font-black">{{ count($aspirations) }}</span> --}}
                        <span class="text-xl font-black">4</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-brand-50 dark:bg-brand-500/5 rounded-2xl border border-brand-100/50 dark:border-brand-500/10">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-sm font-medium text-brand-400">Diproses</span>
                        </div>
                        {{-- <span class="text-xl font-black">{{ collect($aspirations)->where('status', 'Diproses')->count() }}</span> --}}
                        <span class="text-xl font-black">1</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-brand-50 dark:bg-brand-500/5 rounded-2xl border border-brand-100/50 dark:border-brand-500/10">
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-sm font-medium text-brand-400">Selesai</span>
                        </div>
                        {{-- <span class="text-xl font-black">{{ collect($aspirations)->where('status', 'Selesai')->count() }}</span> --}}
                        <span class="text-xl font-black">1</span>
                    </div>
                </div>
            </div>
            {{-- Info Card --}}
            {{-- <x-common.component-card>
                <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Butuh bantuan mendesak?</h4>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                    Jika temuan membahayakan seperti korsleting listrik, segera hubungi petugas keamanan sekolah secara langsung.
                </p>
            </x-common.component-card> --}}
            <div class="mt-auto pt-8 relative">
                <div class="flex relative z-10">
                    {{-- Icon/Illustration --}}
                    <div class="inline-flex p-4 bg-brand-50 dark:bg-brand-500/10 rounded-xl mb-4 shadow-sm border border-brand-100/50">
                        <svg class="w-8 h-8 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    {{-- Text Tips --}}
                    <div class="flex flex-col space-y-1 px-4">
                        <p class="text-sm font-bold text-gray-700 dark:text-gray-200">Tips Cepat</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed italic">
                            Lampirkan foto yang jelas & terang agar laporanmu lebih cepat diverifikasi oleh tim sarana sekolah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        {{-- <x-common.component-card>
            <div class="absolute top-0 right-0 p-8 opacity-5 group-hover:scale-110 transition-transform duration-700">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>

            <div class="space-y-4">
                <h3 class="text-2xl font-black text-brand-900 dark:text-white leading-tight">Progres <br>Paling Ditunggu</h3>
                <div class="h-1.5 w-12 bg-brand-500 rounded-full"></div>
            </div>

            <div class="space-y-6">
                <div class="p-5 bg-brand-50 dark:bg-brand-500/5 rounded-xl border border-brand-100 dark:border-brand-500/20">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-xs font-black uppercase text-brand-500">Project Terupdate</span>
                        <span class="text-xs font-bold text-gray-400">#REP-001</span>
                    </div>
                    <p class="font-bold text-gray-900 dark:text-white mb-4 line-clamp-1">AC Kelas XI PPLG 1</p>
                    <div class="w-full bg-gray-200 dark:bg-gray-800 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-gradient-to-r from-brand-500 to-orange-400 h-full rounded-full animate-pulse" style="width: 75%"></div>
                    </div>
                    <div class="flex justify-between mt-2">
                        <span class="text-[10px] font-bold text-gray-500 uppercase">Status: Sedang Dikerjakan</span>
                        <span class="text-[10px] font-black text-brand-600">75%</span>
                    </div>
                </div>
            </div>
        </x-common.component-card> --}}
    </div>

    <div class="space-y-8">
        <div class="flex items-center justify-between px-2">
            <div class="relative">
                <h3 class="text-title-xs font-bold text-gray-700 dark:text-white uppercase">Riwayat Aspirasi</h3>
            </div>
            <div>
                <a href="" class="group inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand-500 transition-colors">
                    Lihat semua
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 group-hover:translate-x-1 transition-transform">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <x-dashboard.aspiration-card
                status="Selesai"
                title="AC Bocor & Panas"
                location="Lab Komputer 2"
                date="1 Maret 2026"
                image="https://images.unsplash.com/photo-1595844730298-b960ff98fee0?auto=format&fit=crop&w=800&q=80"
                description="AC mengeluarkan air dan suhu tetap panas meski sudah diatur ke 16 derajat."
                feedback="Lampu sudah diganti oleh tim sarana."
            />
        </div>
    </div>
</div>
@endsection
