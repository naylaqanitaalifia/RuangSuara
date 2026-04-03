@extends('layouts.app')


@section('content')
@php
    $status = [
        (object) ['id' => 'Menunggu', 'name' => 'Menunggu'],
        (object) ['id' => 'Proses', 'name' => 'Proses'],
        (object) ['id' => 'Selesai', 'name' => 'Selesai'],
    ]
@endphp

    <x-common.page-breadcrumb
        pageTitle="Aspirasi"
        :breadcrumbs="[
            ['label' => 'Aspirasi', 'url' => route('admin.aspirations.index')],
            ['label' => 'Detail Aspirasi', 'url' => route('admin.aspirations.show', $aspiration)],
        ]"
    />

    <div class="max-w-7xl mx-auto space-y-6 ">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">Detail Aspirasi #08</h2>
            </div>

            <div class="flex items-center gap-3">
                <span class="px-4 py-1.5 text-xs font-bold rounded-full bg-yellow-50 text-yellow-600 ring-1 ring-inset ring-yellow-600/20 dark:bg-yellow-500/10 dark:text-yellow-500">
                    Status: Sedang Diproses (dummy)
                </span>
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
                        <p class="text-md font-bold text-gray-900 dark:text-white leading-tight">{{ $aspiration->student->user->name }}</p>
                        <p class="text-sm text-gray-500 mt-1 uppercase tracking-tight">NIS: {{ $aspiration->student->nis }}</p>
                    </div>
                </div>

                <div class="flex-1 grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Rombel</p>
                        <div class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                            <svg class="size-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            <span class="text-sm font-bold">{{ $aspiration->student->rombel->name }}</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Rayon</p>
                        <div class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                            <svg class="size-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            <span class="text-sm font-bold">{{ $aspiration->student->rayon->name }}</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Lokasi Kejadian</p>
                        <div class="flex items-center gap-2 text-gray-700 dark:text-gray-300">
                            <svg class="size-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span class="text-sm font-bold">{{ $aspiration->location }}</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Kategori</p>
                        <span class="inline-flex items-center rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700 ring-1 ring-inset ring-blue-700/10 dark:bg-blue-500/10 dark:text-blue-400 uppercase">{{ $aspiration->category->name }}</span>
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
                            {{ $aspiration->description }}
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4 flex items-center gap-2">
                        {{-- <span class="size-1.5 rounded-full bg-brand-500"></span> --}}
                        Lampiran Foto ({{ is_array($aspiration->proof) ? count($aspiration->proof): ($aspiration->proof ? 1 : 0) }})
                    </h4>
                    <div class="grid grid-cols-2 gap-4">
                        @php
                        $proofs = is_array($aspiration->proof) ? $aspiration->proof : (is_string($aspiration->proof) ? json_decode($aspiration->proof, true) : []);
                            if (!is_array($proofs) && $aspiration->proof) {
                                $proofs = [$aspiration->proof];
                            }
                        @endphp

                        @foreach ($proofs as $proof)
                            <div class="group relative aspect-video rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-800 shadow-sm transition-all hover:ring-4 hover:ring-brand-500/10">
                                <img src="{{ asset('storage/' . $proof) }}" class="size-full object-cover transition duration-500 group-hover:scale-105" alt="lampiran">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <button class="px-4 py-2 bg-white/20 backdrop-blur-md border border-white/30 rounded-xl text-white text-xs font-bold uppercase tracking-widest">
                                        Lihat Detail
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-common.component-card>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            {{-- Riwayat Tanggapan --}}
            {{-- <x-common.component-card>
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Riwayat Tanggapan
                    </h3>
                </div>

                <div class="flow-root">
                    <ul role="list" class="-mb-8">
                        @forelse($aspiration->responses as $response)
                        <li>
                            <div class="relative pb-8">
                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-800" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-brand-500 flex items-center justify-center ring-8 ring-white dark:ring-gray-900">
                                            <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd" /></svg>
                                        </span>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm text-gray-800 dark:text-gray-300">{{ $response->response }}</p>
                                        </div>
                                        <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                            <time datetime="{{ $response->created_at }}">{{ $response->created_at->diffForHumans() }}</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @empty
                        <p class="text-sm text-gray-500 italic mb-8">Belum ada tanggapan untuk aspirasi ini.</p>
                        @endforelse
                    </ul>
                </div>
            </x-common.component-card> --}}

            <x-common.component-card>
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Riwayat Tanggapan
                    </h3>
                </div>

                <div class="flow-root">
                    <ul role="list" class="-mb-8">
                        @forelse ($aspiration->responses->sortByDesc('created_at') as $response)
                        @php
                    // Logika warna & ikon berdasarkan status saat tanggapan dibuat
                    // Anda bisa menyesuaikan ini dengan kolom 'status' jika ada di tabel responses
                            $isLast = $loop->last;
                            $itemStatus = $response->status ?? 'Proses'; // Default ke Proses jika tidak ada

                            $config = [
                                'Selesai'  => [
                                    'color'   => 'bg-green-500',
                                    'svg'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
                                    'attrs' => 'fill="none" stroke="currentColor" viewBox="0 0 24 24"',
                                ],
                                'Proses'   => [
                                    'color'   => 'bg-brand-500',
                                    'svg'   => '<path fill-rule="evenodd" clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"/>',
                                    'attrs' => 'fill="currentColor" viewBox="0 0 20 20"',
                                ],
                                'Menunggu' => [
                                    'color'   => 'bg-yellow-500',
                                    'svg'   => '<path fill-rule="evenodd" clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-5a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>',
                                    'attrs' => 'fill="currentColor" viewBox="0 0 20 20"',
                                ],
                            ];

                            // $currentConfig = $config[$itemStatus] ?? $config['Proses'];
                            $currentConfig = $config[$response->status] ?? $config['Menunggu'];
                        @endphp

                        <li>
                            <div class="relative pb-8">
                                {{-- Garis vertikal (disembunyikan di item terakhir) --}}
                                @if (!$isLast)
                                    <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-800" aria-hidden="true"></span>
                                @endif

                                <div class="relative flex space-x-3">
                                    <div>
                                        {{-- <span class="h-8 w-8 rounded-full {{ $currentConfig['color'] }} flex items-center justify-center ring-8 ring-white dark:ring-gray-900">
                                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $currentConfig['icon'] }}" />
                                            </svg>
                                        </span> --}}
                                        <span class="h-8 w-8 rounded-full {{ $currentConfig['color'] }} flex items-center justify-center ring-8 ring-white dark:ring-gray-900">
                                            <svg class="h-4 w-4 text-white" {!! $currentConfig['attrs'] !!}>
                                                {!! $currentConfig['svg'] !!}
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm font-bold text-gray-900 dark:text-white">
                                                Status: {{ $itemStatus }}
                                            </p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                {{ $response->feedback }}
                                            </p>
                                            {{-- Info Admin --}}
                                            <p class="text-[10px] mt-2 text-gray-400 uppercase tracking-wider font-medium">
                                                Oleh: {{ $response->admin->name ?? 'System' }}
                                            </p>
                                        </div>
                                        <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                            <time datetime="{{ $response->created_at }}">
                                                {{ $response->created_at->diffForHumans() }}
                                            </time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @empty
                        <p class="text-sm text-gray-500 italic mb-8">Belum ada tanggapan untuk aspirasi ini.</p>
                        @endforelse
                        {{-- Item 1: Status Selesai/Progres Terbaru --}}
                        {{-- <li>
                            <div class="relative pb-8">
                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-800" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white dark:ring-gray-900">
                                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm font-bold text-gray-900 dark:text-white">Status diperbarui ke: Selesai</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Perbaikan AC sudah selesai dilakukan oleh tim teknisi. Silakan cek kembali di lokasi.</p>
                                        </div>
                                        <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                            <time>2 jam yang lalu</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                        {{-- Item 2: Status Diproses --}}
                        {{-- <li>
                            <div class="relative pb-8">
                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-800" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-brand-500 flex items-center justify-center ring-8 ring-white dark:ring-gray-900">
                                            <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm font-bold text-gray-900 dark:text-white">Status diperbarui ke: Diproses</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Laporan telah diverifikasi. Teknisi sedang menuju ke Laboratorium RPL 2.</p>
                                        </div>
                                        <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                            <time>5 jam yang lalu</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                        {{-- Item 3: Laporan Masuk --}}
                        {{-- <li>
                            <div class="relative pb-8">
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-yellow-500 flex items-center justify-center ring-8 ring-white dark:ring-gray-900">
                                            <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 14a6 6 0 110-12 6 6 0 010 12z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm font-bold text-gray-900 dark:text-white">Laporan Diterima</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Aspirasi telah masuk ke sistem dan menunggu antrean verifikasi.</p>
                                        </div>
                                        <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                            <time>1 hari yang lalu</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li> --}}
                    </ul>
                </div>
            </x-common.component-card>

            {{-- Form Berikan Tanggapan --}}
            <x-common.component-card>
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-800">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Berikan Tanggapan
                    </h3>
                </div>

                <form action="{{ route('admin.aspiration.response.store', $aspiration) }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            {{-- <label class="mb-3 block text-xs font-bold uppercase tracking-widest text-gray-400">
                                Update Status Progres
                            </label> --}}
                            {{-- <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <label class="relative flex cursor-pointer rounded-2xl border border-gray-200 p-4 shadow-sm focus:outline-none dark:border-gray-700 has-[:checked]:border-yellow-500 has-[:checked]:ring-2 has-[:checked]:ring-yellow-500/20 has-[:checked]:bg-yellow-50/50 dark:has-[:checked]:bg-yellow-500/5 transition-all">
                                    <input type="radio" name="status" value="Menunggu" class="sr-only">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold uppercase tracking-wider text-yellow-600">Pending</span>
                                        <span class="text-[13px] text-gray-500 mt-1">Menunggu antrean</span>
                                    </div>
                                </label>

                                <label class="relative flex cursor-pointer rounded-2xl border border-gray-200 p-4 shadow-sm focus:outline-none dark:border-gray-700 has-[:checked]:border-brand-500 has-[:checked]:ring-2 has-[:checked]:ring-brand-500/20 has-[:checked]:bg-brand-50/50 dark:has-[:checked]:bg-brand-500/5 transition-all">
                                    <input type="radio" name="status" value="Proses" class="sr-only" checked>
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold uppercase tracking-wider text-brand-600">Diproses</span>
                                        <span class="text-[13px] text-gray-500 mt-1">Sedang dikerjakan</span>
                                    </div>
                                </label>

                                <label class="relative flex cursor-pointer rounded-2xl border border-gray-200 p-4 shadow-sm focus:outline-none dark:border-gray-700 has-[:checked]:border-green-500 has-[:checked]:ring-2 has-[:checked]:ring-green-500/20 has-[:checked]:bg-green-50/50 dark:has-[:checked]:bg-green-500/5 transition-all">
                                    <input type="radio" name="status" value="Selesai" class="sr-only">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold uppercase tracking-wider text-green-600">Selesai</span>
                                        <span class="text-[13px] text-gray-500 mt-1">Sudah tertangani</span>
                                    </div>
                                </label>
                            </div> --}}
                            <x-form.form-elements.select-inputs
                                label="Update Status Progres"
                                name="status"
                                :options="$status"
                                id_field="id"
                                label_field="name"
                                :selected="$aspiration->status ?? 'Menunggu'"
                            />
                        </div>

                        <div>
                            <x-form.form-elements.text-area-inputs
                                label="Deskripsi Lengkap"
                                name="feedback"
                                placeholder="Contoh: Laporan sudah kami terima, teknisi akan segera meluncur ke lokasi..."
                            />
                            {{-- <label class="mb-3 block text-xs font-bold uppercase tracking-widest text-gray-400">
                                Pesan Tanggapan untuk Siswa
                            </label> --}}
                            {{-- <textarea
                                name="feedback"
                                rows="4"
                                placeholder="Contoh: Laporan sudah kami terima, teknisi akan segera meluncur ke lokasi..."
                                class="w-full rounded-2xl border border-gray-300 bg-gray-50/30 px-4 py-4 text-sm text-gray-800 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-white/5 dark:text-white transition-all outline-none"
                            ></textarea> --}}
                            <p class="mt-3 text-xs text-gray-500 flex items-center gap-2 bg-blue-50/50 dark:bg-blue-500/5 w-fit px-3 py-1.5 rounded-lg border border-blue-100 dark:border-blue-500/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Siswa dapat melihat tanggapan yang diberikan.
                            </p>
                        </div>

                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                            <a href="{{ route('admin.aspirations.index') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                                Kembali
                            </a>
                            <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                                Simpan Tangapan
                            </button>
                        </div>
                    </div>
                </form>
            </x-common.component-card>
        </div>
    </div>
@endsection
