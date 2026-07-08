<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Mutasi Stok</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; padding: 0; text-transform: uppercase; font-size: 18px; }
        .header p { margin: 5px 0 0 0; color: #666; font-size: 12px; }
        .meta-info { margin-bottom: 15px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #666; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; text-transform: uppercase; font-size: 11px; }
        .badge-in { color: green; font-weight: bold; }
        .badge-out { color: red; font-weight: bold; }
        .footer-date { text-align: right; margin-top: 30px; font-style: italic; font-size: 11px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Mutasi Stok Barang</h2>
        <p>Sistem Aplikasi Gudang & Inventaris Terintegrasi</p>
    </div>

    <div class="meta-info">
        Periode Laporan : {{ $start_date }} s/d {{ $end_date }} <br>
        Jenis Transaksi : {{ $type === 'all' ? 'Semua Mutasi (Masuk & Keluar)' : ($type === 'in' ? 'Barang Masuk Saja' : 'Barang Keluar Saja') }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 15%;">Kode Barcode</th>
                <th style="width: 25%;">Nama Barang</th>
                <th style="width: 10%;">Jenis</th>
                <th style="width: 8%;">Jumlah</th>
                <th style="width: 15%;">Supplier</th>
                <th style="width: 10%;">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $tx)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($tx->transaction_date)->format('d/m/Y') }}</td>
                    <td>{{ $tx->item->barcode ?? '-' }}</td>
                    <td>{{ $tx->item->name }}</td>
                    <td>
                        <span class="{{ $tx->type === 'in' ? 'badge-in' : 'badge-out' }}">
                            {{ $tx->type === 'in' ? 'MASUK' : 'KELUAR' }}
                        </span>
                    </td>
                    <td>{{ $tx->quantity }}</td>
                    <td>{{ $tx->supplier->name ?? '-' }}</td>
                    <td>{{ $tx->user->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; font-style: italic; color: #888;">
                        Tidak ditemukan riwayat mutasi stok pada periode tanggal ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-date">
        Laporan dicetak otomatis pada: {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>