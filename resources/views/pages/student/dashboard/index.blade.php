@extends('layouts.app') 

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-12">
    
    {{-- 1. Hero Section: Bento Style --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 relative overflow-hidden bg-gradient-to-br from-brand-600 via-brand-500 to-orange-400 rounded-2xl p-10 md:p-14 text-white shadow-2xl shadow-brand-500/30 group">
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
                    <button class="px-6 py-4 bg-white text-brand-600 rounded-2xl font-bold shadow-md hover:scale-105 active:scale-95 transition-all duration-300 flex items-center gap-3">
                        {{-- <div class="p-1 bg-brand-100 rounded-lg"> --}}
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                        {{-- </div> --}}
                        Buat Aspirasi
                    </button>
                    <button class="px-6 py-4 bg-brand-300/30 backdrop-blur-md text-white border border-white/20 rounded-2xl font-bold hover:bg-brand-300/40 transition-all duration-300">
                        Pelajari Panduan
                    </button>
                </div>
            </div>
        </div>

        <x-common.component-card>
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
        </x-common.component-card>
    </div>

    {{-- STATS CARD --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <x-dashboard.stats-card 
            label="Total Laporan" 
            {{-- count="{{ $totalLaporan }}"  --}}
            count="12" 
            color="blue" 
            icon="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184" 
        />
        <x-dashboard.stats-card 
            label="Diproses" 
            {{-- count="{{ $totalDiproses }}"  --}}
            count="3" 
            color="orange" 
            icon="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" 
        />
        
        <x-dashboard.stats-card 
            label="Selesai" 
            {{-- count="{{ $totalSelesai }}"  --}}
            count="9" 
            color="green" 
            icon="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 0 1 9 9v.375M10.125 2.25A3.375 3.375 0 0 1 13.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 0 1 3.375 3.375M9 15l2.25 2.25L15 12" 
        />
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