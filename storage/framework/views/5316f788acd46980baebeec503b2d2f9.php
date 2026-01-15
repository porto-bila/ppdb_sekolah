<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran - <?php echo e($pendaftaran->no_peserta); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 20px;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 12px;
            color: #374151;
        }
        
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        .section-title {
            background-color: #2563eb;
            color: white;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .info-table tr {
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-table td {
            padding: 6px 8px;
            vertical-align: top;
        }
        
        .info-table .label {
            width: 35%;
            color: #4b5563;
            font-weight: 600;
        }
        
        .info-table .value {
            color: #111827;
        }
        
        .subsection-title {
            font-size: 12px;
            font-weight: bold;
            color: #1e40af;
            margin-top: 15px;
            margin-bottom: 8px;
            padding-bottom: 3px;
            border-bottom: 1px solid #cbd5e1;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-verified {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .status-rejected {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 9px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>DETAIL PENDAFTARAN PPDB</h1>
        <p>Nomor Peserta: <strong><?php echo e($pendaftaran->no_peserta); ?></strong></p>
        <p>Tanggal Cetak: <?php echo e(\Carbon\Carbon::now()->format('d F Y H:i')); ?> WIB</p>
    </div>

    <!-- Data Pendaftaran -->
    <div class="section">
        <div class="section-title">DATA PENDAFTARAN</div>
        <table class="info-table">
            <tr>
                <td class="label">Nomor Peserta</td>
                <td class="value"><?php echo e($pendaftaran->no_peserta); ?></td>
            </tr>
            <tr>
                <td class="label">Jenjang Pendidikan</td>
                <td class="value"><?php echo e($pendaftaran->jenjang_pendidikan); ?></td>
            </tr>
            <tr>
                <td class="label">Jenis Pendaftaran</td>
                <td class="value"><?php echo e($pendaftaran->jenis_pendaftaran); ?></td>
            </tr>
            <tr>
                <td class="label">Ijazah Pendidikan</td>
                <td class="value"><?php echo e($pendaftaran->ijazah_pendidikan); ?></td>
            </tr>
            <tr>
                <td class="label">Tanggal Pendaftaran</td>
                <td class="value"><?php echo e($pendaftaran->created_at->format('d F Y H:i')); ?></td>
            </tr>
            <tr>
                <td class="label">Status Verifikasi</td>
                <td class="value">
                    <?php if($konfirmasi): ?>
                        <?php if($konfirmasi->status === 'Terverifikasi'): ?>
                            <span class="status-badge status-verified">Terverifikasi</span>
                        <?php elseif($konfirmasi->status === 'Ditolak'): ?>
                            <span class="status-badge status-rejected">Ditolak</span>
                        <?php else: ?>
                            <span class="status-badge status-pending">Menunggu Verifikasi</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="status-badge status-pending">Belum Diverifikasi</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>

    <!-- Data Peserta Didik -->
    <?php if($pendaftaran->pesertaDidik): ?>
    <div class="section">
        <div class="section-title">DATA PESERTA DIDIK</div>
        <table class="info-table">
            <tr>
                <td class="label">Nama Lengkap</td>
                <td class="value"><strong><?php echo e(strtoupper($pendaftaran->pesertaDidik->nama_lengkap)); ?></strong></td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td class="value"><?php echo e(ucfirst($pendaftaran->pesertaDidik->jenis_kelamin)); ?></td>
            </tr>
            <tr>
                <td class="label">NISN</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->nomer_nisn ?? '-'); ?></td>
            </tr>
            <tr>
                <td class="label">NIK</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->nomer_nik); ?></td>
            </tr>
            <tr>
                <td class="label">Tempat, Tanggal Lahir</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->tempat_lahir); ?>, <?php echo e(\Carbon\Carbon::parse($pendaftaran->pesertaDidik->tanggal_lahir)->format('d F Y')); ?></td>
            </tr>
            <tr>
                <td class="label">Agama</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->agama); ?></td>
            </tr>
            <tr>
                <td class="label">Asal Sekolah</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->nama_asal_sekolah); ?></td>
            </tr>
            <tr>
                <td class="label">Alamat Lengkap</td>
                <td class="value">
                    <?php echo e($pendaftaran->pesertaDidik->alamat_lengkap); ?>, 
                    RT <?php echo e($pendaftaran->pesertaDidik->rt); ?>/RW <?php echo e($pendaftaran->pesertaDidik->rw); ?>, 
                    <?php echo e($pendaftaran->pesertaDidik->nama_kelurahan); ?>, 
                    <?php echo e($pendaftaran->pesertaDidik->kecamatan); ?>, 
                    <?php echo e($pendaftaran->pesertaDidik->kabupaten); ?>, 
                    <?php echo e($pendaftaran->pesertaDidik->provinsi); ?>

                    <?php if($pendaftaran->pesertaDidik->kode_pos): ?>, <?php echo e($pendaftaran->pesertaDidik->kode_pos); ?><?php endif; ?>
                </td>
            </tr>
            <tr>
                <td class="label">Nomor Telepon</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->nomor_telepon); ?></td>
            </tr>
            <tr>
                <td class="label">Tempat Tinggal</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->tempat_tinggal); ?></td>
            </tr>
            <tr>
                <td class="label">Moda Transportasi</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->moda_transportasi); ?></td>
            </tr>
        </table>
    </div>
    <?php endif; ?>

    <!-- Data Periodik -->
    <?php if($pendaftaran->pesertaDidik?->dataPeriodik): ?>
    <div class="section">
        <div class="section-title">DATA PERIODIK</div>
        <table class="info-table">
            <tr>
                <td class="label">Tinggi Badan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->dataPeriodik->tinggi_badan ?? '-'); ?> cm</td>
            </tr>
            <tr>
                <td class="label">Berat Badan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->dataPeriodik->berat_badan ?? '-'); ?> kg</td>
            </tr>
            <tr>
                <td class="label">Jumlah Saudara Kandung</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->dataPeriodik->jumlah_saudara_kandung ?? 0); ?></td>
            </tr>
            <tr>
                <td class="label">Anak Ke-</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->dataPeriodik->anak_ke ?? '-'); ?></td>
            </tr>
            <tr>
                <td class="label">Jarak Tempuh ke Sekolah</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->dataPeriodik->jarak_tempuh_sekolah ?? '-'); ?> km</td>
            </tr>
            <tr>
                <td class="label">Waktu Tempuh</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->dataPeriodik->waktu_tempuh_sekolah ?? '-'); ?> menit</td>
            </tr>
        </table>
    </div>
    <?php endif; ?>

    <!-- Data Orang Tua -->
    <?php if($pendaftaran->pesertaDidik?->orangTua): ?>
    <div class="section">
        <div class="section-title">DATA ORANG TUA</div>
        
        <div class="subsection-title">Data Ayah</div>
        <table class="info-table">
            <tr>
                <td class="label">Nama Ayah</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->nama_ayah); ?></td>
            </tr>
            <tr>
                <td class="label">NIK</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->nik_ayah); ?></td>
            </tr>
            <tr>
                <td class="label">Tempat, Tanggal Lahir</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->tempat_lahir_ayah); ?>, <?php echo e(\Carbon\Carbon::parse($pendaftaran->pesertaDidik->orangTua->tanggal_lahir_ayah)->format('d F Y')); ?></td>
            </tr>
            <tr>
                <td class="label">Pendidikan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->pendidikan_ayah); ?></td>
            </tr>
            <tr>
                <td class="label">Pekerjaan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->pekerjaan_ayah); ?></td>
            </tr>
            <tr>
                <td class="label">Penghasilan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->penghasilan_ayah); ?></td>
            </tr>
            <tr>
                <td class="label">Telepon</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->telepon_ayah); ?></td>
            </tr>
        </table>

        <div class="subsection-title">Data Ibu</div>
        <table class="info-table">
            <tr>
                <td class="label">Nama Ibu</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->nama_ibu); ?></td>
            </tr>
            <tr>
                <td class="label">NIK</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->nik_ibu); ?></td>
            </tr>
            <tr>
                <td class="label">Tempat, Tanggal Lahir</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->tempat_lahir_ibu); ?>, <?php echo e(\Carbon\Carbon::parse($pendaftaran->pesertaDidik->orangTua->tanggal_lahir_ibu)->format('d F Y')); ?></td>
            </tr>
            <tr>
                <td class="label">Pendidikan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->pendidikan_ibu); ?></td>
            </tr>
            <tr>
                <td class="label">Pekerjaan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->pekerjaan_ibu); ?></td>
            </tr>
            <tr>
                <td class="label">Penghasilan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->penghasilan_ibu); ?></td>
            </tr>
            <tr>
                <td class="label">Telepon</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->orangTua->telepon_ibu); ?></td>
            </tr>
        </table>
    </div>
    <?php endif; ?>

    <!-- Data Wali -->
    <?php if($pendaftaran->pesertaDidik?->waliMurid?->nama_wali_murid): ?>
    <div class="section">
        <div class="section-title">DATA WALI MURID</div>
        <table class="info-table">
            <tr>
                <td class="label">Nama Wali</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->waliMurid->nama_wali_murid); ?></td>
            </tr>
            <tr>
                <td class="label">NIK</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->waliMurid->nik_wali_murid ?? '-'); ?></td>
            </tr>
            <tr>
                <td class="label">Pendidikan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->waliMurid->pendidikan_wali ?? '-'); ?></td>
            </tr>
            <tr>
                <td class="label">Pekerjaan</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->waliMurid->pekerjaan_wali ?? '-'); ?></td>
            </tr>
            <tr>
                <td class="label">Telepon</td>
                <td class="value"><?php echo e($pendaftaran->pesertaDidik->waliMurid->telepon_wali ?? '-'); ?></td>
            </tr>
        </table>
    </div>
    <?php endif; ?>

    <!-- Dokumen Berkas -->
    <?php if($berkas): ?>
    <div class="section">
        <div class="section-title">DOKUMEN BERKAS</div>
        <table class="info-table">
            <?php if($berkas->akta_kelahiran): ?>
            <tr>
                <td class="label">Akta Kelahiran</td>
                <td class="value">✓ Tersedia</td>
            </tr>
            <?php endif; ?>
            <?php if($berkas->kartu_nisn): ?>
            <tr>
                <td class="label">Kartu NISN</td>
                <td class="value">✓ Tersedia</td>
            </tr>
            <?php endif; ?>
            <?php if($berkas->kartu_keluarga): ?>
            <tr>
                <td class="label">Kartu Keluarga</td>
                <td class="value">✓ Tersedia</td>
            </tr>
            <?php endif; ?>
            <?php if($berkas->ktp_ortu): ?>
            <tr>
                <td class="label">KTP Orang Tua</td>
                <td class="value">✓ Tersedia</td>
            </tr>
            <?php endif; ?>
            <?php if($berkas->ijazah): ?>
            <tr>
                <td class="label">Ijazah</td>
                <td class="value">✓ Tersedia</td>
            </tr>
            <?php endif; ?>
            <?php if($berkas->rapor): ?>
            <tr>
                <td class="label">Rapor</td>
                <td class="value">✓ Tersedia</td>
            </tr>
            <?php endif; ?>
            <?php if($berkas->pas_foto): ?>
            <tr>
                <td class="label">Pas Foto</td>
                <td class="value">✓ Tersedia</td>
            </tr>
            <?php endif; ?>
            <?php if($berkas->surat_mutasi_pindah): ?>
            <tr>
                <td class="label">Surat Mutasi/Pindah</td>
                <td class="value">✓ Tersedia</td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
    <?php endif; ?>

    <!-- Informasi Verifikasi -->
    <?php if($konfirmasi): ?>
    <div class="section">
        <div class="section-title">INFORMASI VERIFIKASI</div>
        <table class="info-table">
            <tr>
                <td class="label">Status</td>
                <td class="value"><?php echo e($konfirmasi->status); ?></td>
            </tr>
            <?php if($konfirmasi->verified_at): ?>
            <tr>
                <td class="label">Waktu Verifikasi</td>
                <td class="value"><?php echo e($konfirmasi->verified_at->format('d F Y H:i')); ?></td>
            </tr>
            <?php endif; ?>
            <?php if($konfirmasi->catatan_verifikasi): ?>
            <tr>
                <td class="label">Catatan</td>
                <td class="value"><?php echo e($konfirmasi->catatan_verifikasi); ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak dari Sistem PPDB Online</p>
        <p><?php echo e(env('APP_URL')); ?> | Dicetak pada: <?php echo e(\Carbon\Carbon::now()->format('d F Y H:i')); ?> WIB</p>
    </div>
</body>
</html>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/admin/registration/pdf.blade.php ENDPATH**/ ?>