<?php

namespace App\Exports;

use App\Models\Peserta;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PesertaExport implements FromCollection, WithHeadings
{
    protected $kelas_id;

    public function __construct($kelas_id)
    {
        $this->kelas_id = $kelas_id;
    }

    public function collection()
    {
        return Peserta::with('user')
            ->where('kelas_id', $this->kelas_id)
            ->get()
            ->map(function ($peserta) {
                return [
                    'Nama' => $peserta->user->name,
                    'No HP' => $peserta->no_hp,
                    'Aktivitas' => $peserta->aktivitas,
                    'Hobi' => $peserta->hobi,
                    'Tau dari' => $peserta->tau_dari,
                    'Bukti' => $peserta->bukti,
                    'Atas nama' => $peserta->atas_nama,
                ];
            });
    }

    public function headings(): array
    {
        return ['Nama', 'No HP','Aktivitas','Hobi','Tau darimana','Bukti','Atas nama'];
    }
}

