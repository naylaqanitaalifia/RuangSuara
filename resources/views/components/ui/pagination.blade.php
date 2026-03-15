<div class="flex items-center justify-center gap-2 mt-6" x-show="totalPages > 1" x-cloak>
    <button type="button" 
            @click="prevPage" 
            :disabled="currentPage === 1" 
            class="flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
        <span>Prev</span>
    </button>

    <ul class="hidden sm:flex items-center gap-1">
        <template x-for="(page, index) in displayedPages" :key="index">
            <li>
                <button type="button"
                        x-show="page !== '...'" 
                        @click="goToPage(page)" 
                        :class="currentPage === page ? 'bg-brand-500 text-white' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800'"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-sm font-medium transition"
                        x-text="page">
                </button>
                <span x-show="page === '...'" class="flex h-9 w-9 items-center justify-center text-gray-500">...</span>
            </li>
        </template>
    </ul>

    <span class="text-sm font-medium text-gray-600 dark:text-gray-400 sm:hidden">
        <span x-text="currentPage"></span> / <span x-text="totalPages"></span>
    </span>

    <button type="button" 
            @click="nextPage" 
            :disabled="currentPage === totalPages" 
            class="flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
        <span>Next</span>
    </button>
</div>