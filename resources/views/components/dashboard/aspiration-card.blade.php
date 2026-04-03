@props([
    'id',
    'title',
    'location',
    'category',
    'date',
    'proof',
    'status',
    'description',
    'feedback' => null
])

@php
    $isDone = ($status === 'Selesai');
    $color = $isDone ? 'emerald' : 'amber';
    $badgeColor = $isDone ? 'success' : 'warning';

    $proofPaths = is_array($proof) ? ($proof[0] ?? null) : $proof
@endphp

<div class="group relative bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden transition-all duration-300 hover:shadow-xl hover:shadow-gray-200/50 dark:hover:shadow-none hover:border-gray-300 dark:hover:border-gray-700 cursor-pointer">
    <div class="h-48 w-full overflow-hidden">
        <img src="{{ asset('storage/' . $proofPaths) }}" alt="{{ $title }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
    </div>

    <div class="p-6 space-y-4">
        <div class="flex items-center justify-between">
            <x-ui.badge variant="light" color="{{ $badgeColor }}" size="sm" class="rounded-full font-bold px-3 py-1">
                {{ $status }}
            </x-ui.badge>
            <span class="text-[11px] font-medium text-gray-400 tracking-wider">{{ $date }}</span>
        </div>

        <div class="space-y-1">
            <h4 class="text-xl font-bold text-gray-900 dark:text-white truncate">{{ $title }}</h4>
            <div class="flex items-center gap-1 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>

                <span class="text-xs font-medium uppercase">{{ $location }}</span>
            </div>
        </div>

        <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed line-clamp-2">
            {{ $description }}
        </p>

        {{-- @if ($feedback)
            <div class="pl-3 border-l-2 border-{{ $color }}-400 py-0.5 mt-2">
                <p class="text-xs text-gray-600 dark:text-gray-400">
                    <span class="font-bold text-{{ $color }}-600 block mb-0.5">Admin:</span>
                    {{ $feedback }}
                </p>
            </div>
        @endif --}}

        <div class="flex items-center justify-between border-t border-gray-100">
            <p class="text-xs font-medium text-gray-400 tracking-wider">{{ $category }}</p>
            <div class="flex items-center gap-1">
                <a href="{{ route('student.aspirations.show', $id) }}" class="text-sm font-medium text-brand-500">
                    Lihat detail
                </a>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right-icon lucide-arrow-right">
                    <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                </svg>
            </div>
        </div>
    </div>


    {{-- <div class="px-6 pb-6 pt-2">
        <a href="{{ route('student.aspirations.show', $id) }}" class="flex justify-center w-full py-2.5 rounded-lg bg-brand-500 dark:bg-gray-800 text-sm font-semibold text-white dark:text-gray-300 hover:bg-brand-600 dark:hover:bg-gray-700 transition-all">
            Lihat Detail
        </a>
    </div> --}}
</div>
