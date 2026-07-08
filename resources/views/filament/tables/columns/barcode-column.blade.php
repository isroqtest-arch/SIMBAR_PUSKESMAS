<div class="px-4 py-3">
    @if ($getState())
        @php
            // Menggunakan library Picqer untuk menggambar ulang SVG Barcode
            $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
        @endphp
        
        <div class="flex flex-col items-start justify-center">
            <div>
                {!! $generator->getBarcode($getState(), $generator::TYPE_CODE_128, 2, 30) !!}
            </div>
            
            <span class="text-xs text-gray-500 mt-1 font-mono">
                {{ $getState() }}
            </span>
        </div>
    @else
        <span class="text-sm text-gray-400 italic">Belum ada barcode</span>
    @endif
</div>