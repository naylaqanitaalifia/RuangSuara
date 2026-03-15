@extends('layouts.app')

@section('content')

@php
    $aspiration = [
        'status' => 'Selesai',
        'title' => 'AC Bocor & Panas',
        'location' => 'Lab Komputer 2',
        'date' => '1 Maret 2026',
        'images' => [
            'https://images.unsplash.com/photo-1595844730298-b960ff98fee0?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1581092583537-20d51b4b4f1b?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1555680202-c86f0e12f086?auto=format&fit=crop&w=800&q=80',
        ],
        'description' => 'AC bocor parah di sudut kiri ruangan. Air menetes terus menerus sehingga lantai menjadi licin dan suhu ruangan tetap panas meski sudah diatur ke suhu paling rendah.',
        'feedback' => 'AC sudah diperbaiki oleh tim sarana pada tanggal 2 Maret. Pipa pembuangan yang tersumbat sudah dibersihkan.'
    ];

    $status = $aspiration['status'];
    $isDone = $status === 'Selesai';
    $color = $isDone ? 'emerald' : 'amber';
    $badgeColor = $isDone ? 'success' : 'warning';
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
     x-data="{ activeImage: '{{ $aspiration['images'][0] }}' }">

    <div class="mb-6">
        <a href="{{ url()->previous() }}" class="group inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-brand-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 group-hover:-translate-x-1 transition-transform">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7">
            <x-common.component-card>
                <img :src="activeImage"
                     class="w-full h-[420px] object-cover rounded-lg">

                <div class="flex gap-3 mt-4">
                    @foreach($aspiration['images'] as $img)
                    <button
                        @click="activeImage='{{ $img }}'"
                        :class="activeImage === '{{ $img }}'
                        ? 'ring-2 ring-brand-500'
                        : 'opacity-60 hover:opacity-100'"
                        class="w-20 h-20 rounded-lg overflow-hidden transition flex-shrink-0">

                        <img src="{{ $img }}"
                             class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
            </x-common.component-card>
        </div>

        <div class="lg:col-span-5">
            <x-common.component-card>
                <div class="flex items-center justify-between">
                    <x-ui.badge variant="light" color="{{ $badgeColor }}" size="sm" class="rounded-full font-bold px-3 py-1">
                        {{ $status }}
                    </x-ui.badge>

                    <span class="text-sm text-gray-400">
                        {{ $aspiration['date'] }}
                    </span>
                </div>

                <div>
                    <h1 class="text-3xl font-semibold text-gray-900 mb-2">
                        {{ $aspiration['title'] }}
                    </h1>

                    <div class="flex items-center gap-1 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>

                        <span class="text-sm font-medium uppercase">{{ $aspiration['location'] }}</span>
                    </div>
                </div>

                <div class="border-t pt-5">
                    <h3 class="text-md font-semibold text-gray-900 mb-2">
                        Deskripsi
                    </h3>

                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ $aspiration['description'] }}
                    </p>
                </div>

                @if($aspiration['feedback'])
                <div class="border-t pt-5">
                    <div class="bg-brand-50 border border-brand-100 p-4 rounded-xl">

                        <h4 class="text-md font-semibold text-brand-500 mb-2">
                            Respon Admin
                        </h4>

                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ $aspiration['feedback'] }}
                        </p>
                    </div>
                </div>
                @endif
            </x-common.component-card>
        </div>

    </div>

</div>
@endsection