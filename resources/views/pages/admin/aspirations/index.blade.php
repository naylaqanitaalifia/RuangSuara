@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb 
        pageTitle="Aspirations" 
        :breadcrumbs="[
            ['label' => 'Aspirations', 'url' => route('aspirations')]
        ]"
    />
    <div class="space-y-6">
        <x-tables.main-table
            :data="[
                ['nama' => 'Faza Garcia', 'nis' => '12209444', 'rombel' => 'PPLG XI-2', 'rayon' => 'Tajur 4', 'kategori' => '12209123', 'tanggal' => 'PPLG XI-1', 'status' => 'Ciawi 1'],
            ]"
            {{-- editButtonRoute="{{ route('aspiration.edit') }}" --}}
        >
            <x-slot:thead>
                <th class="px-4 py-3 text-start text-theme-sm font-medium text-gray-500 dark:text-gray-400">Sender</th>
                <th class="px-4 py-3 text-start text-theme-sm font-medium text-gray-500 dark:text-gray-400">Category</th>
                <th class="px-4 py-3 text-start text-theme-sm font-medium text-gray-500 dark:text-gray-400">Date</th>
                <th class="px-4 py-3 text-start text-theme-sm font-medium text-gray-500 dark:text-gray-400">Status</th>
            </x-slot:thead>

            <td class="px-4 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900 dark:text-white" x-text="item.nama"></div>
                <div class="flex text-xs text-gray-500 dark:text-gray-400 gap-1">
                    <div x-text="item.nis"></div>
                    <span>|</span>
                    <div x-text="item.rombel"></div>
                </div>
            </td>
            <td class="px-4 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-500 dark:text-gray-400" x-text="item.nis"></div>
            </td>
            <td class="px-4 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-500 dark:text-gray-400" x-text="item.rombel"></div>
            </td>
            <td class="px-4 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-500 dark:text-gray-400" x-text="item.rayon"></div>
            </td>
            <td class="px-4 sm:px-6 py-3.5">
                <div class="flex">
                    <a href="{{ route('aspiration.detail') }}" class="flex items-center justify-center size-9 rounded-lg text-red-500 transition-colors hover:bg-gray-50 dark:hover:bg-red-500/10">
                        <svg class="text-gray-600 cursor-pointer size-5 dark:text-gray-200 dark:hover:text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                        </svg>

                    </a>
                    
                    <button @click="$dispatch('modal-open', { id: item.id, name: item.name })" class="flex items-center justify-center size-9 rounded-lg text-red-500 transition-colors hover:bg-red-50 dark:hover:bg-red-500/10">
                        <svg class="text-red-500 cursor-pointer size-5 dark:text-gray-400 dark:hover:text-red-500" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </td>
        </x-tables.main-table>
    </div>
@endsection
