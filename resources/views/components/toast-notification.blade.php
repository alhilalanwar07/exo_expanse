{{-- Toast Notification Component --}}
{{-- Usage: Add x-data/x-on on parent div, then @include this component --}}
{{-- Parent div needs: x-data="{ toast: { show: false, message: '', type: 'success' } }" --}}
{{--                   x-on:toast.window="toast.message = $event.detail.message; toast.type = $event.detail.type; toast.show = true; setTimeout(() => toast.show = false, 3000)" --}}
<div x-show="toast.show" x-cloak
     x-transition:enter="transform ease-out duration-300 transition"
     x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
     x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed top-4 inset-x-4 sm:inset-x-auto sm:top-5 sm:right-5 sm:w-full max-w-sm mx-auto sm:mx-0 z-50 overflow-hidden rounded-xl shadow-xl ring-1 ring-black/5 pointer-events-auto"
     role="status" aria-live="polite"
     style="z-index: 1100;"
     :class="{
        'bg-white dark:bg-slate-800': true
     }">
    <div class="p-4">
        <div class="flex items-start">
            <div class="shrink-0">
                <!-- Success Icon -->
                <template x-if="toast.type === 'success'">
                    <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </template>
                <!-- Error Icon -->
                <template x-if="toast.type === 'error'">
                    <svg class="h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </template>
                <!-- Deleted Icon -->
                <template x-if="toast.type === 'deleted'">
                    <svg class="h-6 w-6 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                </template>
                <!-- Info Icon -->
                <template x-if="toast.type === 'info'">
                    <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                </template>
            </div>
            <div class="ml-3 w-0 flex-1 pt-0.5">
                <p class="text-sm font-medium text-slate-900 dark:text-white"
                   x-text="toast.type === 'success' ? 'Berhasil!' : (toast.type === 'error' ? 'Gagal!' : (toast.type === 'deleted' ? 'Terhapus' : 'Informasi'))"></p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400" x-text="toast.message"></p>
            </div>
            <div class="ml-4 flex shrink-0">
                <button @click="toast.show = false" class="inline-flex rounded-md text-slate-400 hover:text-slate-500 dark:hover:text-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                    <span class="sr-only">Close</span>
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <!-- Progress bar -->
    <div class="h-1 w-full"
         :class="{
            'bg-emerald-100 dark:bg-emerald-900/30': toast.type === 'success',
            'bg-red-100 dark:bg-red-900/30': toast.type === 'error' || toast.type === 'deleted',
            'bg-blue-100 dark:bg-blue-900/30': toast.type === 'info'
         }">
        <div class="h-full transition-all duration-[3000ms] ease-linear"
             :class="{
                'bg-emerald-500': toast.type === 'success',
                'bg-red-500': toast.type === 'error' || toast.type === 'deleted',
                'bg-blue-500': toast.type === 'info'
             }"
             :style="toast.show ? 'width: 0%' : 'width: 100%'"
             x-init="$watch('toast.show', val => { if(val) { $nextTick(() => $el.style.width = '0%'); setTimeout(() => $el.style.width = '100%', 50) } })">
        </div>
    </div>
</div>
