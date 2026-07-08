<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Barcode</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 20px;
        }
        .grid-container {
            width: 100%;
        }
        /* Mengatur agar dalam 1 baris kertas muat 3 label stiker */
        .barcode-card {
            width: 28%;
            display: inline-block;
            margin: 1%;
            padding: 15px;
            border: 1px dashed #999;
            text-align: center;
            border-radius: 8px;
            page-break-inside: avoid;
        }
        .title {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .code {
            font-size: 11px;
            margin-top: 8px;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>
    <div class="grid-container">
        @foreach($records as $record)
            @if($record->barcode)
                <div class="barcode-card">
                    <div class="title">{{ Str::limit($record->name, 25) }}</div>
                    
                    @php
                        // Menggunakan format PNG Base64 karena PDF kadang kesulitan membaca raw SVG
                        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                        $barcodeBase64 = base64_encode($generator->getBarcode($record->barcode, $generator::TYPE_CODE_39, 2, 50));
                    @endphp
                    
                    <img src="data:image/png;base64,{{ $barcodeBase64 }}" style="max-width: 100%; height: auto;">
                    
                    <div class="code">{{ $record->barcode }}</div>
                </div>
            @endif
        @endforeach
    </div>
</body>
</html> 