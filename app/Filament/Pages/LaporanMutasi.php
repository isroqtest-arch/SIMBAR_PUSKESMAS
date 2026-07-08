<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use App\Models\StockTransaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

// 1. Ubah implementasi menjadi HasSchemas
class LaporanMutasi extends Page implements HasSchemas
{
    // 2. Gunakan trait InteractsWithSchemas
    use InteractsWithSchemas;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedChartBar;
    protected static ?string $navigationLabel = 'Laporan Mutasi';
    protected static ?string $title = 'Cetak Laporan Mutasi Stok';
    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.pages.laporan-mutasi';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'start_date' => Carbon::now()->startOfMonth()->format('Y-m-d'),
            'end_date' => Carbon::now()->format('Y-m-d'),
            'type' => 'all',
        ]);
    }

    // 3. Ubah parameter fungsi dari (Form $form) menjadi (Schema $schema)
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([ // 4. Di v4 menggunakan ->components() bukan ->schema() pada level akar
                Grid::make(3)
                    ->schema([
                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->required(),

                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->required(),

                        Select::make('type')
                            ->label('Jenis Mutasi')
                            ->options([
                                'all' => 'Semua Mutasi',
                                'in' => 'Barang Masuk (In) Saja',
                                'out' => 'Barang Keluar (Out) Saja',
                            ])
                            ->required(),
                    ]),
            ])
            ->statePath('data');
    }

    public function downloadPdf()
    {
        // Validasi dan ambil state form
        $formData = $this->form->getState();

        $query = StockTransaction::with(['item', 'supplier', 'user'])
            ->whereBetween('transaction_date', [$formData['start_date'], $formData['end_date']]);

        // Filter berdasarkan jenis mutasi (in/out)
        if ($formData['type'] !== 'all') {
            $query->where('type', $formData['type']);
        }

        $transactions = $query->orderBy('transaction_date', 'asc')->get();

        $pdfData = [
            'start_date' => Carbon::parse($formData['start_date'])->format('d F Y'),
            'end_date' => Carbon::parse($formData['end_date'])->format('d F Y'),
            'type' => $formData['type'],
            'transactions' => $transactions,
        ];

        // Buat PDF
        $pdf = Pdf::loadView('pdf.laporan-mutasi', $pdfData)->setPaper('a4', 'landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Laporan_Mutasi_Stok_' . $formData['start_date'] . '_to_' . $formData['end_date'] . '.pdf');
    }
}