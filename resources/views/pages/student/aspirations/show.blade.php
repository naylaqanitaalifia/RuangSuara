@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
     x-data="{ activeImage: '{{ asset('storage/' . $aspiration['proof'][0]) }}' }">

    {{-- Kembali --}}
    <div class="mb-6">
        <a href="{{ route('student.aspirations.index') }}" class="group inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 group-hover:-translate-x-1 transition-transform">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- Gambar + Detail --}}
        <div class="lg:col-span-7 space-y-6">

            {{-- Gambar --}}
            <x-common.component-card>
                <div class="relative">
                    <img :src="activeImage" class="w-full h-[420px] object-cover rounded-lg">
                    <div class="absolute bottom-3 left-3 bg-black/50 backdrop-blur-sm text-white text-xs font-medium px-3 py-1.5 rounded-lg flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        {{ $aspiration->location }}
                    </div>
                </div>
                <div class="flex gap-3 mt-4">
                    @foreach($aspiration->proof as $proof)
                    @php
                        $fullUrl = asset('storage/' . $proof);
                    @endphp
                    <button
                        @click="activeImage='{{ $fullUrl }}'"
                        :class="activeImage === '{{ $fullUrl }}' ? 'ring-2 ring-brand-500' : 'opacity-60 hover:opacity-100'"
                        class="w-20 h-20 rounded-lg overflow-hidden transition flex-shrink-0">
                        <img src="{{ $fullUrl }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
            </x-common.component-card>

            {{-- Detail --}}
            <x-common.component-card>
                {{-- <div class="flex items-center justify-between">
                    <x-ui.badge variant="light" color="{{ $badgeColor }}" size="sm" class="rounded-full font-bold px-3 py-1">
                        {{ $status }}
                    </x-ui.badge>
                    <span class="text-sm text-gray-400">{{ $aspiration->date }}</span>
                </div> --}}

                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ $aspiration->title }}</h1>
                    <div class="flex items-center gap-1 text-gray-400 mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span class="text-sm font-medium uppercase">{{ $aspiration->location }}</span>
                    </div>
                </div>

                <div class="border-t dark:border-gray-800 pt-4 space-y-2">
                    <div class="flex items-center gap-3">
                        {{-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text-icon lucide-file-text"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M14 2v5a1 1 0 0 0 1 1h5"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg> --}}
                        <h3 class="text-md font-semibold text-gray-900 dark:text-gray-400 tracking-wider">Deskripsi</h3>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">{{ $aspiration->description }}</p>
                </div>
                <div class="grid grid-cols-3 gap-4 dark:border-gray-800 pt-5">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Kategori</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">Fasilitas Kelas</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Tanggal Laporan</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $aspiration->created_at->translatedFormat('d F Y H:i') }} WIB</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Status</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $aspiration->status }}</p>
                    </div>
                </div>
            </x-common.component-card>
        </div>

        {{-- Tanggapan Admin --}}
        <div class="lg:col-span-5">
            <div class="sticky top-8">
                <x-common.component-card>
                    <h3 class="font-bold text-gray-900 dark:text-white mb-2">Tanggapan Admin</h3>
                    <div class="h-1 w-10 bg-brand-500 rounded-full mb-10"></div>

                    <div class="space-y-0">
                        @forelse($aspiration->responses->reverse() as $response)
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <div @class([
                                        'w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0',
                                        'bg-green-500' => $response->status === 'Selesai',
                                        'bg-brand-500' => $response->status === 'Proses',
                                        'bg-gray-300 dark:bg-gray-600' => $response->status === 'Menunggu',
                                    ])>
                                        @if($response->status === 'Selesai')
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @elseif($response->status === 'Proses')
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                            </svg>
                                        @endif
                                    </div>
                                    @if(!$loop->last)
                                        <div class="w-0.5 flex-1 my-1 bg-gray-200 dark:bg-gray-700"></div>
                                    @endif
                                </div>

                                <div class="pb-6 flex-1">
                                    <div class="flex items-start justify-between gap-2 mb-1">
                                        <span @class([
                                            'text-xs font-bold px-2 py-0.5 rounded-full',
                                            'bg-green-100 text-green-600 dark:bg-green-500/10 dark:text-green-400' => $response->status === 'Selesai',
                                            'bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400' => $response->status === 'Proses',
                                            'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400' => $response->status === 'Menunggu',
                                        ])>{{ $response->status }}</span>
                                        <span class="text-xs text-gray-400 whitespace-nowrap">{{ $response->date }}</span>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">{{ $response->feedback }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="flex flex-col items-center justify-center py-12 text-center">
                                <div class="w-16 h-16 bg-gray-50 dark:bg-gray-800/50 rounded-full flex items-center justify-center mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8 text-gray-400">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785c-.442.496.103 1.285.738 1.033a7.491 7.491 0 0 0 2.693-1.03c.13-.062.285-.083.43-.051 1.05.232 2.15.351 3.282.351Z" />
                                    </svg>
                                </div>
                                <h4 class="text-md font-semibold text-gray-900 dark:text-white">Belum Ada Tanggapan</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 max-w-[300px]">Aspirasimu sedang menunggu antrean untuk ditinjau oleh admin.</p>
                            </div>
                        @endforelse
                    </div>
                </x-common.component-card>
            </div>
        </div>

    </div>
</div>
@endsection
