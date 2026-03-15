{{-- @props([
    'label' => null,
    
]) --}}

{{-- <x-common.component-card title="Select Inputs"> --}}
    {{-- <div>
        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            {{ $label }}
        </label>
        <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
            <select
                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                :class="isOptionSelected && 'text-gray-800 dark:text-white/90'" @change="isOptionSelected = true">
                <option value="" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">
                    Pilih Opsi
                </option>
                <option value="" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">
                    Marketing
                </option>
                <option value="" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">
                    Template
                </option>
                <option value="" class="text-gray-700 dark:bg-gray-900 dark:text-gray-400">
                    Development
                </option>
            </select>
            <span
                class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-700 dark:text-gray-400">
                <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
        </div>
    </div> --}}

    {{-- multiple select --}}
    {{-- <x-form.select.multiple-select/> --}}
{{-- </x-common.component-card> --}}

{{-- @props([
    'label' => null,
    'name' => 'category',
    'options' => ['Marketing', 'Template', 'Development']
])

<div x-data="{ 
    open: false, 
    selected: '', 
    toggle() { this.open = !this.open },
    select(val) { 
        this.selected = val; 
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
            class="h-11 w-full flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm transition-all focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 shadow-theme-xs"
            :class="selected ? 'text-gray-800 dark:text-white/90' : 'text-gray-400 dark:text-white/30'"
        >
            <span x-text="selected ? selected : 'Pilih Opsi'"></span>
            
            <svg :class="open ? 'rotate-180' : ''" class="transition-transform duration-200 text-gray-500 dark:text-gray-400" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>

        <div 
            x-show="open" 
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="absolute mt-2 z-50 w-full rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-lg dark:border-gray-800 dark:bg-gray-950"
            style="display: none;"
        >
            @foreach($options as $option)
                <div 
                    @click="select('{{ $option }}')"
                    class="group flex items-center justify-between px-3 py-2.5 rounded-lg cursor-pointer transition-colors"
                    :class="selected === '{{ $option }}' 
                        ? 'bg-accent-soft text-brand-500 dark:bg-brand-500/10' 
                        : 'text-gray-700 hover:bg-accent-soft dark:text-gray-300 dark:hover:bg-white/5'"
                >
                    <span class="text-sm font-medium">
                        {{ $option }}
                    </span>
                    
                    <template x-if="selected === '{{ $option }}'">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-brand-500">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </template>
                </div>
            @endforeach
        </div>
    </div>

    <input type="hidden" name="{{ $name }}" :value="selected">
</div> --}}

@props([
    'label' => null,
    'name' => 'select_field',
    'options' => [],
    'id_field' => 'id',
    'label_field' => 'name',
])

<div x-data="{ 
    open: false, 
    selectedId: '', 
    selectedLabel: 'Select option', 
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
            class="h-11 w-full flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm transition-all focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 shadow-theme-xs"
            :class="selectedId ? 'text-gray-800 dark:text-white/90' : 'text-gray-400 dark:text-white/30'"
        >
            <span x-text="selectedLabel"></span>
            
            <svg :class="open ? 'rotate-180' : ''" class="transition-transform duration-200 text-gray-500 dark:text-gray-400" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>

        <div 
            x-show="open" 
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="absolute mt-2 z-50 w-full rounded-xl border border-gray-200 bg-white p-1.5 shadow-theme-lg dark:border-gray-800 dark:bg-gray-950"
            style="display: none;"
        >
            @foreach($options as $option)
                @php
                    $id = $option->{$id_field};
                    $label = $option->{$label_field};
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
            @endforeach
        </div>
    </div>

    {{-- Input hidden yang akan terkirim ke database --}}
    <input type="hidden" name="{{ $name }}" :value="selectedId">
</div>