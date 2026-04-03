@props([
    'label' => null,
    'name' => 'select_field',
    'options' => [],
    'id_field' => 'id',
    'label_field' => 'name',
    'selected' => null,
    'state' => 'default',
    'message' => null,
])

@php
    $oldValue = old($name, $selected);

    $hasError = $errors->has($name);
    if ($hasError) {
        $state = 'error';
        $message = $errors->first($name);
    }

    $stateClasses = [
        'default' => 'border-gray-300 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:focus:border-brand-800',
        'error'   => 'border-error-300 focus:border-error-300 focus:ring-error-500/10 dark:border-error-700 dark:focus:border-error-800',
        'success' => 'border-success-300 focus:border-success-300 focus:ring-success-500/10 dark:border-success-700 dark:focus:border-success-800',
    ];

    $currentClass = $stateClasses[$state] ?? $stateClasses['default'];

    $selectedLabel = 'Pilih opsi';
    if ($oldValue) {
        foreach ($options as $option) {
            if ((string) $option->$id_field === (string) $oldValue) {
                $selectedLabel = $option->$label_field;
                break;
            }
        }
    }
@endphp

<div x-data="{
    open: false,
    selectedId: '{{ $oldValue ?? '' }}',
    selectedLabel: '{{ $selectedLabel }}',
    toggle() { this.open = !this.open },
    select(id, label) {
        this.selectedId = id;
        this.selectedLabel = label;
        this.open = false;
    }
}" @click.outside="open = false" class="relative w-full">

    @if($label)
        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            {{ $label }}
        </label>
    @endif

    <div class="relative">
        <button
            type="button"
            @click="toggle"
            class="h-11 w-full flex items-center justify-between rounded-lg border bg-white px-4 py-2.5 text-sm transition-all focus:border-brand-500 focus:ring-4 dark:border-gray-700 dark:bg-gray-900 shadow-theme-xs {{ $currentClass }}"
            :class="selectedId ? 'text-gray-800 dark:text-white/90' : 'text-gray-400 dark:text-white/30'"
        >
            <span x-text="selectedLabel"></span>

            @if($state === 'error')
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2.58325 7.99967C2.58325 5.00813 5.00838 2.58301 7.99992 2.58301C10.9915 2.58301 13.4166 5.00813 13.4166 7.99967C13.4166 10.9912 10.9915 13.4163 7.99992 13.4163C5.00838 13.4163 2.58325 10.9912 2.58325 7.99967ZM7.99992 1.08301C4.17995 1.08301 1.08325 4.17971 1.08325 7.99967C1.08325 11.8196 4.17995 14.9163 7.99992 14.9163C11.8199 14.9163 14.9166 11.8196 14.9166 7.99967C14.9166 4.17971 11.8199 1.08301 7.99992 1.08301ZM7.09932 5.01639C7.09932 5.51345 7.50227 5.91639 7.99932 5.91639H7.99999C8.49705 5.91639 8.89999 5.51345 8.89999 5.01639C8.89999 4.51933 8.49705 4.11639 7.99999 4.11639H7.99932C7.50227 4.11639 7.09932 4.51933 7.09932 5.01639ZM7.99998 11.8306C7.58576 11.8306 7.24998 11.4948 7.24998 11.0806V7.29627C7.24998 6.88206 7.58576 6.54627 7.99998 6.54627C8.41419 6.54627 8.74998 6.88206 8.74998 7.29627V11.0806C8.74998 11.4948 8.41419 11.8306 7.99998 11.8306Z" fill="#F04438"/></svg>
            @elseif($state === 'success')
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2.61792 8.00034C2.61792 5.02784 5.0276 2.61816 8.00009 2.61816C10.9726 2.61816 13.3823 5.02784 13.3823 8.00034C13.3823 10.9728 10.9726 13.3825 8.00009 13.3825C5.0276 13.3825 2.61792 10.9728 2.61792 8.00034ZM8.00009 1.11816C4.19917 1.11816 1.11792 4.19942 1.11792 8.00034C1.11792 11.8013 4.19917 14.8825 8.00009 14.8825C11.801 14.8825 14.8823 11.8013 14.8823 8.00034C14.8823 4.19942 11.801 1.11816 8.00009 1.11816ZM10.5192 7.266C10.8121 6.97311 10.8121 6.49823 10.5192 6.20534C10.2264 5.91245 9.75148 5.91245 9.45858 6.20534L7.45958 8.20434L6.54162 7.28638C6.24873 6.99349 5.77385 6.99349 5.48096 7.28638C5.18807 7.57927 5.18807 8.05415 5.48096 8.34704L6.92925 9.79533C7.0699 9.93599 7.26067 10.015 7.45958 10.015C7.6585 10.015 7.84926 9.93599 7.98991 9.79533L10.5192 7.266Z" fill="#12B76A"/></svg>
            @else
                <svg :class="open ? 'rotate-180' : ''" class="transition-transform duration-200 text-gray-500 dark:text-gray-400" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            @endif
        </button>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="absolute mt-2 z-50 w-full rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-lg dark:border-gray-800 dark:bg-gray-950"
            style="display: none;"
        >
            @forelse($options as $option)
                @php
                    $id = $option->$id_field;
                    $label = $option->$label_field;
                @endphp

                <div
                    @click="select('{{ $id }}', '{{ $label }}')"
                    class="group flex items-center justify-between px-3 py-2.5 rounded-lg cursor-pointer transition-colors"
                    :class="selectedId === '{{ $id }}'
                        ? 'bg-accent-soft text-brand-500 dark:bg-brand-500/10'
                        : 'text-gray-700 hover:bg-accent-soft dark:text-gray-300 dark:hover:bg-white/5'"
                >
                    <span class="text-sm font-medium">
                        {{ $label }}
                    </span>

                    <template x-if="selectedId === '{{ $id }}'">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-brand-500">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </template>
                </div>
            @empty
                <div class="p-2 text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Tidak ada data tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Input hidden yang akan terkirim ke database --}}
    <input type="hidden" id="{{ $name }}" name="{{ $name }}" :value="selectedId">

    @if($message)
        <p class="mt-1.5 text-theme-xs {{ $state === 'error' ? 'text-error-500' : ($state === 'success' ? 'text-success-500' : 'text-gray-500') }}">
            {{ $message }}
        </p>
    @endif
</div>
