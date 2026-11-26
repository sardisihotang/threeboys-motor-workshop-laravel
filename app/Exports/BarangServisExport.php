<?php

namespace App\Exports;

use App\Models\BarangServis;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class BarangServisExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected string $mode;

    public function __construct(string $mode = 'lengkap')
    {
        $this->mode = $mode;
    }

    public function collection(): \Illuminate\Support\Collection
    {
        if ($this->mode === 'kosong') {
            return collect([]); // Mengembalikan data kosong murni (Hanya Header)
        }
        return BarangServis::where('tipe', 'barang')->orderBy('nama', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'BARCODE',
            'AUTO BARCODE (Y/T)',
            'NAMA ITEM',
            'SATUAN',
            'HARGA MODAL',
            'HARGA JUAL',
            'STOK AWAL',
            'STOK MINIMUM',
            'JENIS KOMISI',
            'NILAI KOMISI'
        ];
    }

    public function map($row): array
    {
        if ($this->mode === 'template') {
            return [
                $row->barcode, 'T', $row->nama, $row->satuan,
                0, 0, 0, $row->stok_minimum, $row->jenis_komisi_mekanik, 0
            ];
        } else {
            return [
                $row->barcode, 'T', $row->nama, $row->satuan,
                $row->harga_modal, $row->harga_jual, 0,
                $row->stok_minimum, $row->jenis_komisi_mekanik, $row->nilai_komisi_mekanik
            ];
        }
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $rowCount = 2000; 

                $validAuto = $sheet->getCell('B2')->getDataValidation();
                $validAuto->setType(DataValidation::TYPE_LIST)->setAllowBlank(false)->setShowDropDown(true)->setFormula1('"Y,T"');
                $sheet->setDataValidation("B2:B{$rowCount}", $validAuto);

                $validSatuan = $sheet->getCell('D2')->getDataValidation();
                $validSatuan->setType(DataValidation::TYPE_LIST)->setAllowBlank(true)->setShowDropDown(true)->setFormula1('"Pcs,Botol,Set,Liter"');
                $sheet->setDataValidation("D2:D{$rowCount}", $validSatuan);

                $validKomisi = $sheet->getCell('I2')->getDataValidation();
                $validKomisi->setType(DataValidation::TYPE_LIST)->setAllowBlank(true)->setShowDropDown(true)->setFormula1('"nominal,persen"');
                $sheet->setDataValidation("I2:I{$rowCount}", $validKomisi);

                foreach(range('A','J') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
                $sheet->getStyle('A1:J1')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['rgb' => '0D6EFD']]
                ]);
            },
        ];
    }
}