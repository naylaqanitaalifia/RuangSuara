@props([
    'label',
    'name',
    'value' => '',
    'placeholder' => '',
    'message'
])

<div>
    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-400">
        {{ $label }}
    </label>
    <textarea 
        type="text" 
        value="{{ $value }}" 
        name="{{ $name }}" 
        placeholder="{{ $placeholder }}" 
        rows="6"
    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>

    {{-- @if($message)
        <p class="mt-1.5 text-theme-xs {{ $state === 'error' ? 'text-error-500' : ($state === 'success' ? 'text-success-500' : 'text-gray-500') }}">
            {{ $message }}
        </p>
    @endif --}}
</div>