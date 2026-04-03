@props([
    'label',
    'name' => 'proof',
    'state' => 'default',
    'message' => null
])

@php
    // $hasError = $errors->has($name) || $errors->has($name.'.*');
    // $message = $errors->first($name) ?: $errors->first($name.'.*');

    $hasError = $errors->has($name) || $errors->has($name . '.*');
    if ($hasError) {
        $state = 'error';
        $message = $errors->first($name) ?: $errors->first($name . '.*'); // ?: -> elvis operator, kalo upload 5 gambar, foto ke-3 error, laravel simpen pesan di proof.2
        /*
            $errors->first('proof') -> bakal kosong
            $errors->first('proof' . '.*') -> bakal isi pesan errror foto ke-3
            kalo pake ?:, aplikasi bakal otomatis pilih yang ada isinya. Jadi informasinya akurat ke user.
        */
    }

    $stateClasses = [
        'default' => 'border-gray-300 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:focus:border-brand-800',
        'error'   => 'border-error-300 focus:border-error-300 focus:ring-error-500/10 dark:border-error-700 dark:focus:border-error-800',
        'success' => 'border-success-300 focus:border-success-300 focus:ring-success-500/10 dark:border-success-700 dark:focus:border-success-800',
    ];

    $currentClass = $stateClasses[$state] ?? $stateClasses['default'];
@endphp

<div x-data="{
        files: [],
        isDragging: false,
        dataTransfer: new DataTransfer(),
        handleFiles(fileList) {
            Array.from(fileList).forEach(file => {
                this.dataTransfer.items.add(file);
            });
            {{-- document.getElementById('image-input').files = this.dataTransfer.files; --}}
            this.$refs.input.files = this.dataTransfer.files;
            this.files = Array.from(this.dataTransfer.files).map(file => URL.createObjectURL(file));
        },
        removeFile(index) {
            this.dataTransfer.items.remove(index);
            {{-- document.getElementById('image-input').files = this.dataTransfer.files; --}}
            this.$refs.input.files = this.dataTransfer.files;
            this.files = Array.from(this.dataTransfer.files).map(file => URL.createObjectURL(file));
        }
    }"
    class="space-y-2">

    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
        {{ $label }}
    </label>

    <div class="relative group">
        <input type="file"
               name="{{ $name }}[]"
               multiple
               class="hidden"
               x-ref="input"
               id="image-input"
               @change="handleFiles($event.target.files)">

        <label for="image-input"
               @dragover.prevent="isDragging = true"
               @dragleave.prevent="isDragging = false"
               @drop.prevent="isDragging = false; handleFiles($event.dataTransfer.files)"
               :class="isDragging ? 'border-brand-500 bg-brand-50/50' : '{{ $currentClass }}'"
               class="flex flex-col items-center justify-center w-full h-64 cursor-pointer transition-all border-2 border-dashed rounded-lg bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">

            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mb-2 text-gray-400">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>

            <span class="text-sm text-gray-500 dark:text-white/60">
                <span class="font-semibold text-brand-500">Klik</span> atau seret foto ke sini
            </span>
            <span class="text-xs text-gray-400 mt-1">JPEG, PNG, JPG, hingga 5MB per file</span>
        </label>

        {{-- Icon untuk Error/Success --}}
        @if($state === 'error' || $state === 'success')
            <span class="absolute bottom-3 right-3">
                @if($state === 'error')
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2.58325 7.99967C2.58325 5.00813 5.00838 2.58301 7.99992 2.58301C10.9915 2.58301 13.4166 5.00813 13.4166 7.99967C13.4166 10.9912 10.9915 13.4163 7.99992 13.4163C5.00838 13.4163 2.58325 10.9912 2.58325 7.99967ZM7.99992 1.08301C4.17995 1.08301 1.08325 4.17971 1.08325 7.99967C1.08325 11.8196 4.17995 14.9163 7.99992 14.9163C11.8199 14.9163 14.9166 11.8196 14.9166 7.99967C14.9166 4.17971 11.8199 1.08301 7.99992 1.08301ZM7.09932 5.01639C7.09932 5.51345 7.50227 5.91639 7.99932 5.91639H7.99999C8.49705 5.91639 8.89999 5.51345 8.89999 5.01639C8.89999 4.51933 8.49705 4.11639 7.99999 4.11639H7.99932C7.50227 4.11639 7.09932 4.51933 7.09932 5.01639ZM7.99998 11.8306C7.58576 11.8306 7.24998 11.4948 7.24998 11.0806V7.29627C7.24998 6.88206 7.58576 6.54627 7.99998 6.54627C8.41419 6.54627 8.74998 6.88206 8.74998 7.29627V11.0806C8.74998 11.4948 8.41419 11.8306 7.99998 11.8306Z" fill="#F04438"/></svg>
                @else
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2.61792 8.00034C2.61792 5.02784 5.0276 2.61816 8.00009 2.61816C10.9726 2.61816 13.3823 5.02784 13.3823 8.00034C13.3823 10.9728 10.9726 13.3825 8.00009 13.3825C5.0276 13.3825 2.61792 10.9728 2.61792 8.00034ZM8.00009 1.11816C4.19917 1.11816 1.11792 4.19942 1.11792 8.00034C1.11792 11.8013 4.19917 14.8825 8.00009 14.8825C11.801 14.8825 14.8823 11.8013 14.8823 8.00034C14.8823 4.19942 11.801 1.11816 8.00009 1.11816ZM10.5192 7.266C10.8121 6.97311 10.8121 6.49823 10.5192 6.20534C10.2264 5.91245 9.75148 5.91245 9.45858 6.20534L7.45958 8.20434L6.54162 7.28638C6.24873 6.99349 5.77385 6.99349 5.48096 7.28638C5.18807 7.57927 5.18807 8.05415 5.48096 8.34704L6.92925 9.79533C7.0699 9.93599 7.26067 10.015 7.45958 10.015C7.6585 10.015 7.84926 9.93599 7.98991 9.79533L10.5192 7.266Z" fill="#12B76A"/></svg>
                @endif
            </span>
        @endif
    </div>

    @if($message)
        <p class="mt-1.5 text-theme-xs {{ $state === 'error' ? 'text-error-500' : ($state === 'success' ? 'text-success-500' : 'text-gray-500') }}">
            {{ $message }}
        </p>
    @endif

    {{-- Preview Grid --}}
    <div class="grid grid-cols-4 gap-3" x-show="files.length > 0">
        <template x-for="(file, index) in files" :key="file">
            <div class="aspect-square rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 relative group">
                <img :src="file" class="w-full h-full object-cover">
                {{-- Tombol hapus --}}
                <button type="button"
                    @click="removeFile(index)"
                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M6.04289 16.5418C5.65237 16.9323 5.65237 17.5655 6.04289 17.956C6.43342 18.3465 7.06658 18.3465 7.45711 17.956L11.9987 13.4144L16.5408 17.9565C16.9313 18.347 17.5645 18.347 17.955 17.9565C18.3455 17.566 18.3455 16.9328 17.955 16.5423L13.4129 12.0002L17.955 7.45808C18.3455 7.06756 18.3455 6.43439 17.955 6.04387C17.5645 5.65335 16.9313 5.65335 16.5408 6.04387L11.9987 10.586L7.45711 6.04439C7.06658 5.65386 6.43342 5.65386 6.04289 6.04439C5.65237 6.43491 5.65237 7.06808 6.04289 7.4586L10.5845 12.0002L6.04289 16.5418Z" fill="" />
                    </svg>
                </button>
            </div>
        </template>
    </div>
</div>
