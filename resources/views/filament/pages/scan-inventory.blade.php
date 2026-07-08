<x-filament-panels::page>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <div class="p-8 bg-gradient-to-br from-primary-50 via-white to-gray-50 rounded-2xl shadow-md ring-1 ring-gray-950/5 dark:from-gray-800 dark:via-gray-900 dark:to-gray-900 dark:ring-white/10"
         x-data="barcodeScanner()">
         
        <div class="mb-8 text-center md:text-left border-b border-gray-200 dark:border-gray-700 pb-5">
            <h2 class="text-3xl font-extrabold bg-clip-text bg-gradient-to-r from-primary-600 to-indigo-600 dark:from-primary-400 dark:to-indigo-400 mb-2">
                Mode Pengeluaran Cepat
            </h2>
            <p class="text-base text-gray-600 dark:text-gray-400">
                Pilih metode pemindaian untuk memotong stok aplikasi gudang secara otomatis dan <i>real-time</i>.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="p-6 bg-gradient-to-br from-blue-50 to-white border border-blue-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 dark:from-blue-950/30 dark:to-gray-900 dark:border-blue-900/50 relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-blue-200 rounded-full opacity-30 dark:bg-blue-800/30 blur-3xl transition-transform group-hover:scale-110"></div>

                <div class="mb-5 relative z-10">
                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-blue-100 text-blue-700 dark:bg-blue-900/60 dark:text-blue-300 mb-3 border border-blue-200 dark:border-blue-800">
                        <x-heroicon-s-bolt class="w-4 h-4" /> Respon Kilat
                    </span>
                    <h3 class="font-extrabold text-xl text-gray-800 dark:text-gray-100">Alat Scanner Fisik</h3>
                </div>
                
                <div class="relative z-10">
                    <input 
                        type="text" 
                        wire:model.live="barcode" 
                        wire:keydown.enter="processScan"
                        id="barcode-input"
                        autofocus
                        placeholder="Arahkan scanner ke barcode..."
                        class="w-full text-lg py-3 px-4 rounded-xl border-blue-200 shadow-inner focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-800/80 dark:border-blue-800 dark:text-white placeholder-blue-300 dark:placeholder-gray-500 transition-all"
                    >
                    <p class="mt-3 text-xs text-blue-600 dark:text-blue-400 flex items-center gap-1.5 font-medium">
                        <x-heroicon-o-information-circle class="w-4 h-4" /> Pastikan kursor berkedip di dalam kotak.
                    </p>
                </div>
            </div>

            <div class="p-6 bg-gradient-to-br from-emerald-50 to-white border border-emerald-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 dark:from-emerald-950/30 dark:to-gray-900 dark:border-emerald-900/50 relative overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-emerald-200 rounded-full opacity-30 dark:bg-emerald-800/30 blur-3xl transition-transform group-hover:scale-110"></div>

                <div class="mb-5 relative z-10">
                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-900/60 dark:text-emerald-300 mb-3 border border-emerald-200 dark:border-emerald-800">
                        <x-heroicon-s-camera class="w-4 h-4" /> Mode Fleksibel
                    </span>
                    <h3 class="font-extrabold text-xl text-gray-800 dark:text-gray-100">Kamera Perangkat</h3>
                </div>
                
                <div class="relative z-10">
                    <div x-show="!isScanning">
                        <button type="button" @click="startScanner()" class="w-full py-3 px-4 flex justify-center items-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold rounded-xl hover:from-emerald-600 hover:to-teal-700 shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                            <x-heroicon-o-viewfinder-circle class="w-6 h-6 animate-pulse" /> Nyalakan Kamera
                        </button>
                        <p class="mt-3 text-xs text-emerald-600 dark:text-emerald-400 text-center font-medium">
                            Cocok untuk pendataan keliling.
                        </p>
                    </div>

                    <div x-show="isScanning" style="display: none;">
                        <button type="button" @click="stopScanner()" class="w-full mb-4 py-2 px-4 flex justify-center items-center gap-2 bg-rose-50 text-rose-700 font-bold rounded-xl hover:bg-rose-100 dark:bg-rose-900/30 dark:text-rose-300 transition-colors border border-rose-200 dark:border-rose-800/50">
                            <x-heroicon-o-x-mark class="w-5 h-5" /> Matikan Kamera
                        </button>
                        <div id="reader" class="w-full rounded-xl overflow-hidden border-4 border-emerald-400 dark:border-emerald-500 shadow-inner bg-black"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('barcodeScanner', () => ({
                html5QrCode: null,
                isScanning: false,

                startScanner() {
    this.isScanning = true;
    
    this.html5QrCode = new Html5Qrcode("reader");

    // Konfigurasi tambahan untuk mengenali barcode fisik dengan lebih agresif
    const config = { 
        fps: 15, // Ditingkatkan ke 15 agar lebih responsif
        qrbox: { width: 300, height: 150 },
        // Penting: Batasi hanya pada barcode tipe tertentu agar scanner lebih fokus
        formatsToSupport: [ 
            Html5QrcodeSupportedFormats.CODE_39,
            Html5QrcodeSupportedFormats.CODE_128, 
            Html5QrcodeSupportedFormats.EAN_13, 
            Html5QrcodeSupportedFormats.EAN_8, 
            Html5QrcodeSupportedFormats.QR_CODE 
        ]
    };

    this.html5QrCode.start(
        { facingMode: "environment" },
        config,
        (decodedText) => {
            // Berhenti scan sementara setelah terbaca
            this.stopScanner();
            this.playBeep();
            
            // Gunakan $wire.dispatch untuk versi Filament terbaru
            $wire.dispatch('barcode-scanned', { barcode: decodedText });
            $wire.processScan(decodedText); 
        },
        (errorMessage) => {
            // Kita biarkan kosong agar tidak membanjiri console
        }
    ).catch((err) => {
        console.error("Gagal memulai kamera", err);
        alert("Kamera gagal diakses. Pastikan Anda mengizinkan akses kamera dan menggunakan HTTPS.");
        this.isScanning = false;
    });
},

                stopScanner() {
                    if (this.html5QrCode) {
                        this.html5QrCode.stop().then(() => {
                            this.isScanning = false;
                            this.html5QrCode.clear();
                        }).catch((err) => {
                            console.error("Gagal menghentikan kamera", err);
                        });
                    } else {
                        this.isScanning = false;
                    }
                },
                
                playBeep() {
                    let ctx = new (window.AudioContext || window.webkitAudioContext)();
                    let osc = ctx.createOscillator();
                    osc.connect(ctx.destination);
                    osc.frequency.value = 800;
                    osc.start();
                    setTimeout(() => osc.stop(), 100);
                }
            }))
        })
    </script>
</x-filament-panels::page>