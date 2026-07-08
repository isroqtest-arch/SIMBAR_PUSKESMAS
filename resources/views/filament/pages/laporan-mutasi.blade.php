<x-filament-panels::page>
    <script src="https://cdn.tailwindcss.com"></script>

    <div class="p-8 bg-gradient-to-br from-primary-50 via-white to-gray-50 rounded-2xl shadow-md ring-1 ring-gray-950/5 dark:from-gray-800 dark:via-gray-900 dark:to-gray-900 dark:ring-white/10">
        
        <div class="mb-6 border-b border-gray-200 dark:border-gray-700 pb-4">
            <h3 class="text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-indigo-600 dark:from-primary-400 dark:to-indigo-400">
                Filter & Export Laporan
            </h3>
            <p class="text-xs text-gray-500 mt-1">Silakan tentukan rentang tanggal laporan mutasi barang yang ingin Anda unduh.</p>
        </div>

        <form wire:submit.prevent="downloadPdf" class="space-y-6">
            {{ $this->form }}

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-3 flex items-center gap-2 bg-gradient-to-r from-primary-500 to-indigo-600 text-lime-600 font-bold rounded-xl hover:from-primary-600 hover:to-indigo-700 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Unduh Laporan PDF
                </button>
            </div>
        </form>

    </div>
</x-filament-panels::page>