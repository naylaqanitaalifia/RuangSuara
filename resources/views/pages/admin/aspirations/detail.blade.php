@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb 
        pageTitle="Aspirations"
        :breadcrumbs="[
            ['label' => 'Aspirations', 'url' => route('aspirations')],
            ['label' => 'Aspiration Detail', 'url' => route('aspiration.detail')],
        ]"
    />

    <div class="max-w-7xl mx-auto space-y-6 ">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">Detail Aspirasi #08</h2>
            </div>
            
            <div class="flex items-center gap-3">
                <span class="px-4 py-1.5 text-xs font-bold rounded-full bg-yellow-50 text-yellow-600 ring-1 ring-inset ring-yellow-600/20 dark:bg-yellow-500/10 dark:text-yellow-500">
                    Status: Sedang Diproses
                </span>
                <form action="#" method="POST" onsubmit="return confirm('Hapus aspirasi ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2.5 text-gray-400 hover:text-red-600 bg-white dark:bg-white/5 rounded-xl border border-gray-200 dark:border-gray-800 transition-all shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <x-common.component-card>
            <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Informasi Laporan Masuk
                </h3>
            </div>
            <div class="pb-4 border-b border-gray-200 dark:border-gray-800 flex flex-col md:flex-row md:items-center gap-6">
                <div class="flex items-center gap-4 pr-6 md:border-r border-gray-200 dark:border-gray-800">
                    {{-- <div class="
                     rounded-2xl bg-brand-500 text-white flex items-center justify-center font-bold text-xl shadow-lg shadow-brand-500/20">SR</div> --}}
                    <img src="{{ asset('images/user/owner.jpg') }}" alt="" class="size-16 rounded-xl object-cover shadow-lg">
                    <div>
                        <p class="text-md font-bold text-gray-900 dark:text-white leading-tight">Willy Catson</p>
                        <p class="text-sm text-gray-500 mt-1 uppercase tracking-tight">NIS: 12345678</p>
                    </div>
                </div>

                <div class="flex-1 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Rombel</p>
                        <div class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                            <svg class="size-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            <span class="text-sm font-bold">PPLG XIII-1</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Rayon</p>
                        <div class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                            <svg class="size-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            <span class="text-sm font-bold">Cicurug 4</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Lokasi Kejadian</p>
                        <div class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                            <svg class="size-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span class="text-sm font-bold">Lab RPL 1</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Kategori</p>
                        <span class="inline-flex items-center rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700 ring-1 ring-inset ring-blue-700/10 dark:bg-blue-500/10 dark:text-blue-400 uppercase">Fasilitas</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-7">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4 flex items-center gap-2">
                        {{-- <span class="size-1.5 rounded-full bg-brand-500"></span> --}}
                        Deskripsi Masalah
                    </h4>
                    <div class="relative rounded-2xl bg-gray-50 p-4 dark:bg-white/[0.02] border border-gray-100 dark:border-gray-800">
                        <p class="text-sm leading-relaxed text-gray-700 dark:text-gray-300 font-medium">
                            "Papan tulis di Lab RPL 1 sudah penuh dengan coretan permanen dan sulit dihapus. Kami mohon untuk dilakukan pembersihan atau penggantian agar KBM lebih nyaman."
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4 flex items-center gap-2">
                        {{-- <span class="size-1.5 rounded-full bg-brand-500"></span> --}}
                        Lampiran Foto
                    </h4>
                    <div class="group relative aspect-video rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-800 shadow-sm transition-all hover:ring-4 hover:ring-brand-500/10">
                        <img src="https://via.placehold.com/100x100" class="size-full object-cover transition duration-500 group-hover:scale-105" alt="lampiran">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <button class="px-4 py-2 bg-white/20 backdrop-blur-md border border-white/30 rounded-xl text-white text-xs font-bold uppercase tracking-widest">
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </x-common.component-card>
        
        <x-common.component-card>
            <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Berikan Tanggapan
                </h3>
            </div>

            <form action="#" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="mb-3 block text-xs font-bold uppercase tracking-widest text-gray-400">
                            Update Status Progres
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <label class="relative flex cursor-pointer rounded-2xl border border-gray-200 p-4 shadow-sm focus:outline-none dark:border-gray-700 has-[:checked]:border-yellow-500 has-[:checked]:ring-2 has-[:checked]:ring-yellow-500/20 has-[:checked]:bg-yellow-50/50 dark:has-[:checked]:bg-yellow-500/5 transition-all">
                                <input type="radio" name="status" value="pending" class="sr-only">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold uppercase tracking-wider text-yellow-600">Pending</span>
                                    <span class="text-[13px] text-gray-500 mt-1">Menunggu antrean</span>
                                </div>
                            </label>

                            <label class="relative flex cursor-pointer rounded-2xl border border-gray-200 p-4 shadow-sm focus:outline-none dark:border-gray-700 has-[:checked]:border-brand-500 has-[:checked]:ring-2 has-[:checked]:ring-brand-500/20 has-[:checked]:bg-brand-50/50 dark:has-[:checked]:bg-brand-500/5 transition-all">
                                <input type="radio" name="status" value="proses" class="sr-only" checked>
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Diproses</span>
                                    <span class="text-[13px] text-gray-500 mt-1">Sedang dikerjakan</span>
                                </div>
                            </label>

                            <label class="relative flex cursor-pointer rounded-2xl border border-gray-200 p-4 shadow-sm focus:outline-none dark:border-gray-700 has-[:checked]:border-green-500 has-[:checked]:ring-2 has-[:checked]:ring-green-500/20 has-[:checked]:bg-green-50/50 dark:has-[:checked]:bg-green-500/5 transition-all">
                                <input type="radio" name="status" value="selesai" class="sr-only">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold uppercase tracking-wider text-green-600">Selesai</span>
                                    <span class="text-[13px] text-gray-500 mt-1">Sudah tertangani</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="mb-3 block text-xs font-bold uppercase tracking-widest text-gray-400">
                            Pesan Tanggapan untuk Siswa
                        </label>
                        <textarea 
                            rows="4" 
                            placeholder="Contoh: Laporan sudah kami terima, teknisi akan segera meluncur ke lokasi..."
                            class="w-full rounded-2xl border border-gray-300 bg-gray-50/30 px-4 py-4 text-sm text-gray-800 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-white/5 dark:text-white transition-all outline-none"
                        ></textarea>
                        <p class="mt-3 text-xs text-gray-500 flex items-center gap-2 bg-blue-50/50 dark:bg-blue-500/5 w-fit px-3 py-1.5 rounded-lg border border-blue-100 dark:border-blue-500/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Siswa akan menerima notifikasi setelah tanggapan dikirim.
                        </p>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                        <a href="{{ route('aspirations') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                            Kembali
                        </a>
                        <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                            Simpan Respons
                        </button>
                    </div>
                </div>
            </form>
        </x-common.component-card>
    </div>
@endsection