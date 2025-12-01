<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements FromCollection, WithHeadings, WithColumnWidths, WithStyles
{
    protected $reportType;
    protected $month;
    protected $year;
    protected $lokasi;
    protected $bertemu;

    public function __construct($reportType, $month, $year, $lokasi, $bertemu)
    {
        $this->reportType = $reportType;
        $this->month = $month;
        $this->year = $year;
        $this->lokasi = $lokasi;
        $this->bertemu = $bertemu;
    }

    public function collection()
    {
        $query = Kunjungan::select('nama', 'alamat', 'no_hp', 'instansi', 'gender', 'tujuan', 'rincian', 'tanggal', 'jam', 'bertemu');

        if ($this->reportType === 'monthly') {
            return $query->whereMonth('tanggal', $this->month)
                ->whereYear('tanggal', $this->year)
                ->when($this->lokasi && $this->lokasi !== 'keseluruhan', function ($query) {
                    return $query->where('lokasi', $this->lokasi);
                })
                ->when($this->bertemu, function ($query) {
                    return $query->where('bertemu', $this->bertemu);
                })
                ->get();
        } elseif ($this->reportType === 'annual') {
            return $query->whereYear('tanggal', $this->year)
                ->when($this->lokasi && $this->lokasi !== 'keseluruhan', function ($query) {
                    return $query->where('lokasi', $this->lokasi);
                })
                ->when($this->bertemu, function ($query) {
                    return $query->where('bertemu', $this->bertemu);
                })
                ->get();
        }

        return collect(); // Return an empty collection if reportType is invalid
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Alamat',
            'No HP',
            'Instansi',
            'Gender',
            'Tujuan',
            'Rincian',
            'Tanggal',
            'Jam',
            'Bertemu'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 35, // Nama
            'B' => 35, // Alamat
            'C' => 15, // No HP
            'D' => 25, // Instansi
            'E' => 10, // Gender
            'F' => 30, // Tujuan
            'G' => 30, // Rincian
            'H' => 18, // Tanggal
            'I' => 10, // Jam
            'J' => 20, // Bertemu
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFFF00'], // Latar belakang kuning
                ],
            ],
        ];
    }
}
