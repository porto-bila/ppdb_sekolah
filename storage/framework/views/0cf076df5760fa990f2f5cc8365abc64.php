<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Pendaftaran - <?php echo e($pendaftaran->no_peserta); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 4px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 25px;
            background: linear-gradient(to bottom, #eff6ff, #ffffff);
            padding-top: 15px;
            border-radius: 8px 8px 0 0;
        }
        
        .header h1 {
            font-size: 28px;
            color: #1e40af;
            margin-bottom: 8px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        .header h2 {
            font-size: 16px;
            color: #374151;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 11px;
            color: #6b7280;
            margin-top: 8px;
            font-style: italic;
        }
        
        .card-content {
            display: table;
            width: 100%;
            border: 3px solid #2563eb;
            border-radius: 10px;
            padding: 25px;
            background-color: #ffffff;
        }
        
        .photo-section {
            display: table-cell;
            width: 180px;
            vertical-align: top;
            text-align: center;
            padding-right: 20px;
            border-right: 2px solid #e5e7eb;
        }
        
        .photo-placeholder {
            width: 140px;
            height: 160px;
            border: 2px dashed #9ca3af;
            background-color: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            overflow: hidden;
        }
        
        .photo-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .photo-placeholder span {
            color: #6b7280;
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            line-height: 1.5;
        }
        
        .qr-code {
            margin-top: 20px;
        }
        
        .qr-code img {
            width: 120px;
            height: 120px;
            border: 1px solid #e5e7eb;
            padding: 5px;
        }
        
        .info-section {
            display: table-cell;
            vertical-align: top;
            padding-left: 20px;
        }
        
        .no-peserta {
            background-color: #2563eb;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            letter-spacing: 2px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .info-table tr {
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-table tr:last-child {
            border-bottom: none;
        }
        
        .info-table td {
            padding: 10px 8px;
            vertical-align: top;
        }
        
        .info-table .label {
            width: 170px;
            color: #4b5563;
            font-weight: 600;
            font-size: 11px;
        }
        
        .info-table .value {
            color: #111827;
            font-size: 12px;
            font-weight: 500;
        }
        
        .footer {
            margin-top: 35px;
            border-top: 2px solid #e5e7eb;
            padding-top: 15px;
            display: table;
            width: 100%;
            font-size: 10px;
            color: #6b7280;
        }
        
        .footer-left {
            display: table-cell;
            width: 50%;
            vertical-align: middle;
        }
        
        .footer-right {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: middle;
        }
        
        .notes {
            margin-top: 25px;
            padding: 12px 15px;
            background-color: #fef3c7;
            border-left: 5px solid #f59e0b;
            font-size: 10px;
            border-radius: 4px;
        }
        
        .notes h4 {
            color: #92400e;
            margin-bottom: 8px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .notes ul {
            list-style-position: inside;
            color: #78350f;
            margin-left: 0;
            padding-left: 0;
        }
        
        .notes li {
            margin-bottom: 4px;
            line-height: 1.5;
        }
        
        .signature-section {
            margin-top: 35px;
            display: table;
            width: 100%;
        }
        
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 10px;
        }
        
        .signature-box p {
            font-size: 11px;
            line-height: 1.6;
            margin-bottom: 5px;
        }
        
        .signature-line {
            margin-top: 70px;
            border-bottom: 1px solid #000;
            padding-top: 5px;
            display: inline-block;
            min-width: 200px;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>SISTEM PPDB</h1>
            <h2>Kartu Pendaftaran Peserta Didik Baru</h2>
            <p><strong>PPDB Sekolah</strong></p>
        </div>
        
        <!-- Card Content -->
        <div class="card-content">
            <!-- Photo & QR Section -->
            <div class="photo-section">
                <div class="photo-placeholder">
                    <?php if($pasFoto): ?>
                        <img src="<?php echo e($pasFoto); ?>" alt="Pas Foto">
                    <?php else: ?>
                        <span>PAS FOTO<br>3x4</span>
                    <?php endif; ?>
                </div>
                <div class="qr-code">
                    <?php if($qrCode): ?>
                        <img src="data:image/png;base64,<?php echo e($qrCode); ?>" alt="QR Code">
                    <?php else: ?>
                        <div style="width: 120px; height: 120px; border: 2px dashed #cbd5e1; background-color: #f8fafc; display: flex; align-items: center; justify-content: center; font-size: 9px; text-align: center; color: #94a3b8; line-height: 1.4; padding: 10px;">
                            <span>QR Code<br>Tidak Tersedia<br><small style="font-size: 8px;">(Install Imagick)</small></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Info Section -->
            <div class="info-section">
                <div class="no-peserta">
                    <?php echo e($pendaftaran->no_peserta); ?>

                </div>
                
                <table class="info-table">
                    <tr>
                        <td class="label">Nama Lengkap</td>
                        <td class="value">: <?php echo e(strtoupper($peserta->nama_lengkap)); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Jenis Kelamin</td>
                        <td class="value">: <?php echo e(ucfirst($peserta->jenis_kelamin)); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Tempat, Tanggal Lahir</td>
                        <td class="value">: <?php echo e($peserta->tempat_lahir); ?>, <?php echo e(\Carbon\Carbon::parse($peserta->tanggal_lahir)->format('d F Y')); ?></td>
                    </tr>
                    <tr>
                        <td class="label">NISN</td>
                        <td class="value">: <?php echo e($peserta->nomer_nisn ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td class="label">NIK</td>
                        <td class="value">: <?php echo e($peserta->nomer_nik); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Asal Sekolah</td>
                        <td class="value">: <?php echo e($peserta->nama_asal_sekolah); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Jenjang Pendidikan</td>
                        <td class="value">: <?php echo e($pendaftaran->jenjang_pendidikan); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Jenis Pendaftaran</td>
                        <td class="value">: <?php echo e($pendaftaran->jenis_pendaftaran); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Alamat</td>
                        <td class="value">: <?php echo e($peserta->alamat_lengkap); ?>, RT <?php echo e($peserta->rt); ?>/RW <?php echo e($peserta->rw); ?>, <?php echo e($peserta->nama_kelurahan); ?>, <?php echo e($peserta->kecamatan); ?>, <?php echo e($peserta->kabupaten); ?></td>
                    </tr>
                    <tr>
                        <td class="label">No. Telepon</td>
                        <td class="value">: <?php echo e($peserta->nomor_telepon); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Notes -->
        <div class="notes">
            <h4>CATATAN PENTING:</h4>
            <ul>
                <li>Kartu pendaftaran ini adalah bukti sah pendaftaran peserta didik baru</li>
                <li>Harap membawa kartu ini saat melakukan verifikasi berkas</li>
                <li>Simpan kartu ini dengan baik hingga proses pendaftaran selesai</li>
                <?php if(!$pasFoto): ?>
                <li>Tempel pas foto 3x4 pada kolom yang telah disediakan</li>
                <?php endif; ?>
                <li>Untuk informasi lebih lanjut, hubungi: <?php echo e(env('WHATSAPP_NUMBER', '081234567890')); ?></li>
            </ul>
        </div>
        
        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <p>Mengetahui,<br>Panitia PPDB</p>
                <div class="signature-line">
                    (................................)
                </div>
            </div>
            <div class="signature-box">
                <p><?php echo e(\Carbon\Carbon::now()->format('d F Y')); ?><br>Calon Peserta Didik</p>
                <div class="signature-line">
                    (................................)
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-left">
                <small>Dicetak pada: <?php echo e(\Carbon\Carbon::now()->format('d F Y H:i')); ?> WIB</small>
            </div>
            <div class="footer-right">
                <small>Sistem PPDB Online - <?php echo e(env('APP_URL')); ?></small>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/pdf/registration-card.blade.php ENDPATH**/ ?>