<?php

namespace App\Exports;

use App\Models\Pendaftaran;

class RegistrationExport
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function export()
    {
        $query = Pendaftaran::with([
            'pesertaDidik',
            'pesertaDidik.dataPeriodik',
            'pesertaDidik.orangTua',
            'pesertaDidik.waliMurid',
            'konfirmasiPemberkasan',
        ]);

        if (!empty($this->filters['jenjang'])) {
            $query->where('jenjang_pendidikan', $this->filters['jenjang']);
        }

        if (!empty($this->filters['status'])) {
            $query->whereHas('konfirmasiPemberkasan', function($q) {
                $q->where('status', $this->filters['status']);
            });
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV
        $filename = 'data-pendaftaran-' . date('Y-m-d') . '.csv';
        $handle = fopen('php://output', 'w');
        
        // Set headers untuk download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Add BOM untuk Excel compatibility
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($handle, $this->headings());
        
        // Data rows
        foreach ($data as $pendaftaran) {
            fputcsv($handle, $this->map($pendaftaran));
        }
        
        fclose($handle);
        exit;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No. Peserta',
            'Nama Lengkap',
            'Jenis Kelamin',
            'NISN',
            'NIK',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Agama',
            'Asal Sekolah',
            'Jenjang Pendidikan',
            'Jenis Pendaftaran',
            'Ijazah Pendidikan',
            'Alamat',
            'RT/RW',
            'Kelurahan',
            'Kecamatan',
            'Kabupaten',
            'Provinsi',
            'Kode Pos',
            'Tempat Tinggal',
            'Moda Transportasi',
            'Nomor Telepon',
            'Nama Ayah',
            'Pekerjaan Ayah',
            'Penghasilan Ayah',
            'Telepon Ayah',
            'Nama Ibu',
            'Pekerjaan Ibu',
            'Penghasilan Ibu',
            'Telepon Ibu',
            'Nama Wali',
            'Telepon Wali',
            'Status Verifikasi',
            'Catatan Verifikasi',
            'Tanggal Pendaftaran',
        ];
    }

    /**
     * @param Pendaftaran $pendaftaran
     * @return array
     */
    public function map($pendaftaran): array
    {
        $peserta = $pendaftaran->pesertaDidik;
        $orangTua = $peserta?->orangTua;
        $wali = $peserta?->waliMurid;

        return [
            $pendaftaran->no_peserta,
            $peserta->nama_lengkap ?? '-',
            ucfirst($peserta->jenis_kelamin ?? '-'),
            $peserta->nomer_nisn ?? '-',
            $peserta->nomer_nik ?? '-',
            $peserta->tempat_lahir ?? '-',
            $peserta->tanggal_lahir ? \Carbon\Carbon::parse($peserta->tanggal_lahir)->format('d/m/Y') : '-',
            $peserta->agama ?? '-',
            $peserta->nama_asal_sekolah ?? '-',
            $pendaftaran->jenjang_pendidikan,
            $pendaftaran->jenis_pendaftaran,
            $pendaftaran->ijazah_pendidikan,
            $peserta->alamat_lengkap ?? '-',
            ($peserta->rt ?? '-') . '/' . ($peserta->rw ?? '-'),
            $peserta->nama_kelurahan ?? '-',
            $peserta->kecamatan ?? '-',
            $peserta->kabupaten ?? '-',
            $peserta->provinsi ?? '-',
            $peserta->kode_pos ?? '-',
            $peserta->tempat_tinggal ?? '-',
            $peserta->moda_transportasi ?? '-',
            $peserta->nomor_telepon ?? '-',
            $orangTua->nama_ayah ?? '-',
            $orangTua->pekerjaan_ayah ?? '-',
            $orangTua->penghasilan_ayah ?? '-',
            $orangTua->telepon_ayah ?? '-',
            $orangTua->nama_ibu ?? '-',
            $orangTua->pekerjaan_ibu ?? '-',
            $orangTua->penghasilan_ibu ?? '-',
            $orangTua->telepon_ibu ?? '-',
            $wali->nama_wali_murid ?? '-',
            $wali->telepon_wali ?? '-',
            $pendaftaran->konfirmasiPemberkasan?->status ?? '-',
            $pendaftaran->konfirmasiPemberkasan?->catatan_verifikasi ?? '-',
            $pendaftaran->created_at->format('d/m/Y H:i'),
        ];
    }
}
