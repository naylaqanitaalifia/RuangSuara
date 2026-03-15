@props(['label'])

<div x-data="{ 
        files: [], 
        isDragging: false,
        handleFiles(fileList) {
            this.files = Array.from(fileList).map(file => URL.createObjectURL(file));
            // Sinkronisasi dengan input file asli agar tetap bisa disubmit
            document.getElementById('image-input').files = fileList;
        } 
    }" 
    class="space-y-2">
    
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
        {{ $label }}
    </label>

    <div class="relative group">
        <input type="file" 
               name="images[]" 
               multiple 
               class="hidden" 
               id="image-input" 
               @change="handleFiles($event.target.files)">
        
        <label for="image-input" 
               @dragover.prevent="isDragging = true"
               @dragleave.prevent="isDragging = false"
               @drop.prevent="isDragging = false; handleFiles($event.dataTransfer.files)"
               :class="isDragging ? 'border-brand-500 bg-brand-50/50' : 'border-gray-300 dark:border-gray-700'"
               class="flex flex-col items-center justify-center w-full h-40 dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>

            <span class="text-sm text-gray-500 dark:text-white/60">
                <span class="font-semibold text-brand-500">Klik</span> atau seret foto ke sini
            </span>
        </label>
    </div>

    <div class="grid grid-cols-4 gap-4" x-show="files.length > 0">
        <template x-for="file in files" :key="file">
            <div class="aspect-square rounded-lg overflow-hidden border border-gray-300 dark:border-gray-700 relative">
                <img :src="file" class="w-full h-full object-cover">
            </div>
        </template>
    </div>
</div>