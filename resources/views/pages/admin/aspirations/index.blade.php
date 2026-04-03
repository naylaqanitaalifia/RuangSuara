@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb
        pageTitle="Aspirasi"
        :breadcrumbs="[
            ['label' => 'Aspirasi', 'url' => route('admin.aspirations.index')]
        ]"
    />
    <div class="space-y-6">
        <x-tables.main-table
            :from="$aspirations->firstItem()"
            :to="$aspirations->lastItem()"
            :total="$aspirations->total()"
        >
            <x-slot:thead>
                <th class="px-4 py-3 text-start text-theme-sm font-medium text-gray-500 dark:text-gray-400">Tanggal</th>
                <th class="px-4 py-3 text-start text-theme-sm font-medium text-gray-500 dark:text-gray-400">Pengirim</th>
                <th class="px-4 py-3 text-start text-theme-sm font-medium text-gray-500 dark:text-gray-400">Kategori</th>
                <th class="px-4 py-3 text-start text-theme-sm font-medium text-gray-500 dark:text-gray-400">Aspirasi</th>
                <th class="px-4 py-3 text-start text-theme-sm font-medium text-gray-500 dark:text-gray-400">Status</th>
            </x-slot:thead>

            @foreach ($aspirations as $aspiration)
                <tr>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $aspiration->created_at->translatedFormat('d M Y, H:i') }}</div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $aspiration->student->user->name ?? 'Pengguna tidak ditemukan' }}</div>
                        <div class="flex text-xs text-gray-500 dark:text-gray-400 gap-1">
                            <div>{{ $aspiration->student->nis }}</div>
                            <span>|</span>
                            <div>{{ $aspiration->student->rombel->name }}</div>
                        </div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $aspiration->category->name }}</div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ Str::limit($aspiration->description, 30) }}</div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $aspiration->status ?? '-' }}</div>
                    </td>
                    <td class="px-4 sm:px-6 py-3.5">
                        <div class="flex">
                            <a href="{{ route('admin.aspirations.show', $aspiration) }}" class="flex items-center justify-center size-9 rounded-lg text-red-500 transition-colors hover:bg-gray-50 dark:hover:bg-red-500/10">
                                <svg class="text-gray-600 cursor-pointer size-5 dark:text-gray-200 dark:hover:text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                </svg>
                            </a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-tables.main-table>
    </div>
@endsection
