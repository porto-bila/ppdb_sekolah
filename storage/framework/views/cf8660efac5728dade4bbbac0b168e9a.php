<div>
    <!-- Progress Steps -->
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="row g-3 justify-content-center">
                <!--[if BLOCK]><![endif]--><?php for($step = 1; $step <= $totalSteps; $step++): ?>
                <div class="col-6 col-md-2 text-center">
                    <div class="step-item">
                        <div class="step-number rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2 <?php echo e($currentStep >= $step ? 'bg-primary text-white' : 'bg-light text-muted border'); ?>" 
                             style="width: 50px; height: 50px; font-size: 1.2rem; font-weight: 700; line-height: 1;">
                            <?php echo e($step); ?>

                        </div>
                        <div class="step-title small <?php echo e($currentStep >= $step ? 'text-primary fw-semibold' : 'text-muted'); ?>">
                            <!--[if BLOCK]><![endif]--><?php if($step === 1): ?> Data Pendaftaran
                            <?php elseif($step === 2): ?> Data Peserta
                            <?php elseif($step === 3): ?> Data Periodik
                            <?php elseif($step === 4): ?> Data Orang Tua
                            <?php elseif($step === 5): ?> Data Wali
                            <?php elseif($step === 6): ?> Upload Berkas
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    </div>
                </div>
                <?php endfor; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>
    </div>

    <!--[if BLOCK]><![endif]--><?php if(session()->has('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Error!</strong> <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    <!-- Form Card -->
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">
                <!--[if BLOCK]><![endif]--><?php if($currentStep === 1): ?> <i class="bi bi-1-circle-fill text-primary"></i> Data Pendaftaran
                <?php elseif($currentStep === 2): ?> <i class="bi bi-2-circle-fill text-primary"></i> Data Peserta Didik
                <?php elseif($currentStep === 3): ?> <i class="bi bi-3-circle-fill text-primary"></i> Data Periodik
                <?php elseif($currentStep === 4): ?> <i class="bi bi-4-circle-fill text-primary"></i> Data Orang Tua
                <?php elseif($currentStep === 5): ?> <i class="bi bi-5-circle-fill text-primary"></i> Data Wali (Opsional)
                <?php elseif($currentStep === 6): ?> <i class="bi bi-6-circle-fill text-primary"></i> Upload Berkas
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </h4>
        </div>
        <div class="card-body">
            <form wire:submit.prevent="handleSubmit">
            
            <!-- Step 1: Data Pendaftaran -->
            <!--[if BLOCK]><![endif]--><?php if($currentStep === 1): ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenjang Pendidikan <span class="text-danger">*</span></label>
                        <select wire:model="jenjang_pendidikan" class="form-select">
                            <option value="">Pilih Jenjang</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                        </select>
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['jenjang_pendidikan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Pendaftaran <span class="text-danger">*</span></label>
                        <select wire:model="jenis_pendaftaran" class="form-select">
                            <option value="">Pilih Jenis Pendaftaran</option>
                            <option value="Baru">Baru</option>
                            <option value="Pindahan">Pindahan</option>
                        </select>
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['jenis_pendaftaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ijazah Pendidikan <span class="text-danger">*</span></label>
                        <select wire:model="ijazah_pendidikan" class="form-select">
                            <option value="">Pilih Ijazah</option>
                            <option value="SMP FORMAL">SMP FORMAL</option>
                            <option value="SMA FORMAL">SMA FORMAL</option>
                            <option value="PAKET B">PAKET B</option>
                            <option value="PAKET C">PAKET C</option>
                        </select>
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['ijazah_pendidikan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea wire:model="catatan_pendaftaran" class="form-control" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

            <!-- Step 2: Data Peserta Didik -->
            <!--[if BLOCK]><![endif]--><?php if($currentStep === 2): ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" wire:model="nama_lengkap" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama_lengkap'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select wire:model="jenis_kelamin" class="form-select">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="ikhwan">Ikhwan</option>
                            <option value="akhwat">Akhwat</option>
                        </select>
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NISN</label>
                        <input type="text" wire:model="nomer_nisn" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK <span class="text-danger">*</span></label>
                        <input type="text" wire:model="nomer_nik" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nomer_nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                        <input type="text" wire:model="tempat_lahir" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tempat_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" wire:model="tanggal_lahir" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tanggal_lahir'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Agama</label>
                        <input type="text" wire:model="agama" class="form-control" value="Islam">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea wire:model="alamat_lengkap" rows="3" class="form-control"></textarea>
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['alamat_lengkap'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">RT <span class="text-danger">*</span></label>
                        <input type="text" wire:model="rt" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['rt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">RW <span class="text-danger">*</span></label>
                        <input type="text" wire:model="rw" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['rw'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Dusun</label>
                        <input type="text" wire:model="nama_dusun" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" wire:model="kode_pos" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kelurahan <span class="text-danger">*</span></label>
                        <input type="text" wire:model="nama_kelurahan" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama_kelurahan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" wire:model="kecamatan" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['kecamatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kabupaten <span class="text-danger">*</span></label>
                        <input type="text" wire:model="kabupaten" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['kabupaten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Provinsi <span class="text-danger">*</span></label>
                        <input type="text" wire:model="provinsi" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['provinsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Nama Asal Sekolah <span class="text-danger">*</span></label>
                        <input type="text" wire:model="nama_asal_sekolah" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama_asal_sekolah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Tinggal <span class="text-danger">*</span></label>
                        <select wire:model="tempat_tinggal" class="form-select">
                            <option value="">Pilih Tempat Tinggal</option>
                            <option value="Bersama orang tua">Bersama orang tua</option>
                            <option value="Wali">Wali</option>
                            <option value="Kos">Kos</option>
                            <option value="Asrama">Asrama</option>
                            <option value="Panti Asuhan">Panti Asuhan</option>
                            <option value="Saudara kandung">Saudara kandung</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tempat_tinggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Moda Transportasi <span class="text-danger">*</span></label>
                        <select wire:model="moda_transportasi" class="form-select">
                            <option value="">Pilih Moda Transportasi</option>
                            <option value="Jalan kaki">Jalan kaki</option>
                            <option value="Kendaraan pribadi">Kendaraan pribadi</option>
                            <option value="Kendaraan Umum">Kendaraan Umum</option>
                            <option value="Angkot">Angkot</option>
                            <option value="Pete-pete">Pete-pete</option>
                            <option value="Jemputan Sekolah">Jemputan Sekolah</option>
                            <option value="Ojek">Ojek</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['moda_transportasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" wire:model="nomor_telepon" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nomor_telepon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

            <!-- Step 3: Data Periodik -->
            <!--[if BLOCK]><![endif]--><?php if($currentStep === 3): ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" wire:model="tinggi_badan" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" wire:model="berat_badan" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Saudara Kandung</label>
                        <input type="number" wire:model="jumlah_saudara_kandung" min="0" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Anak Ke- <span class="text-danger">*</span></label>
                        <input type="number" wire:model="anak_ke" min="1" class="form-control">
                        <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['anak_ke'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jarak Tempuh ke Sekolah (km)</label>
                        <input type="number" step="0.1" wire:model="jarak_tempuh_sekolah" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Waktu Tempuh (menit)</label>
                        <input type="number" wire:model="waktu_tempuh_sekolah" class="form-control">
                    </div>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

            <!-- Step 4: Data Orang Tua -->
            <!--[if BLOCK]><![endif]--><?php if($currentStep === 4): ?>
                <div>
                    <!-- Data Ayah -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3"><i class="bi bi-person-fill me-2"></i>Data Ayah</h5>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Nama Ayah <span class="text-danger">*</span></label>
                                <input type="text" wire:model="nama_ayah" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIK Ayah <span class="text-danger">*</span></label>
                                <input type="text" wire:model="nik_ayah" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nik_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" wire:model="tanggal_lahir_ayah" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tanggal_lahir_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" wire:model="tempat_lahir_ayah" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tempat_lahir_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pendidikan <span class="text-danger">*</span></label>
                                <select wire:model="pendidikan_ayah" class="form-select">
                                    <option value="">Pilih</option>
                                    <option value="Tidak sekolah">Tidak sekolah</option>
                                    <option value="Putus sekolah">Putus sekolah</option>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA">SMA</option>
                                    <option value="D1">D1</option>
                                    <option value="D2">D2</option>
                                    <option value="D3">D3</option>
                                    <option value="D4">D4</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['pendidikan_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pekerjaan <span class="text-danger">*</span></label>
                                <select wire:model="pekerjaan_ayah" class="form-select">
                                    <option value="">Pilih</option>
                                    <option value="Tidak bekerja">Tidak bekerja</option>
                                    <option value="Nelayan">Nelayan</option>
                                    <option value="Petani">Petani</option>
                                    <option value="Peternak">Peternak</option>
                                    <option value="PNS/TNI/POLRI">PNS/TNI/POLRI</option>
                                    <option value="Karyawan Swasta">Karyawan Swasta</option>
                                    <option value="Pedagang Kecil">Pedagang Kecil</option>
                                    <option value="Pedagang Besar">Pedagang Besar</option>
                                    <option value="Wiraswasta">Wiraswasta</option>
                                    <option value="Wirausaha">Wirausaha</option>
                                    <option value="Buruh">Buruh</option>
                                    <option value="Pensiunan">Pensiunan</option>
                                    <option value="Meninggal Dunia">Meninggal Dunia</option>
                                    <option value="Lain-lain">Lain-lain</option>
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['pekerjaan_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Penghasilan <span class="text-danger">*</span></label>
                                <select wire:model="penghasilan_ayah" class="form-select">
                                    <option value="">Pilih</option>
                                    <option value="<500.000"><500.000</option>
                                    <option value="500.000 - 999.999">500.000 - 999.999</option>
                                    <option value="1jt - 1.999.999">1jt - 1.999.999</option>
                                    <option value="2jt - 4.999.999">2jt - 4.999.999</option>
                                    <option value="5jt - 20jt">5jt - 20jt</option>
                                    <option value=">20jt">>20jt</option>
                                    <option value="Meninggal Dunia">Meninggal Dunia</option>
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['penghasilan_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Telepon <span class="text-danger">*</span></label>
                                <input type="text" wire:model="telepon_ayah" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['telepon_ayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" wire:model="email_ayah" class="form-control">
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Data Ibu -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3"><i class="bi bi-person-fill me-2"></i>Data Ibu</h5>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Nama Ibu <span class="text-danger">*</span></label>
                                <input type="text" wire:model="nama_ibu" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nama_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIK Ibu <span class="text-danger">*</span></label>
                                <input type="text" wire:model="nik_ibu" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['nik_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" wire:model="tanggal_lahir_ibu" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tanggal_lahir_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" wire:model="tempat_lahir_ibu" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['tempat_lahir_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pendidikan <span class="text-danger">*</span></label>
                                <select wire:model="pendidikan_ibu" class="form-select">
                                    <option value="">Pilih</option>
                                    <option value="Tidak sekolah">Tidak sekolah</option>
                                    <option value="Putus sekolah">Putus sekolah</option>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA">SMA</option>
                                    <option value="D1">D1</option>
                                    <option value="D2">D2</option>
                                    <option value="D3">D3</option>
                                    <option value="D4">D4</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['pendidikan_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pekerjaan <span class="text-danger">*</span></label>
                                <select wire:model="pekerjaan_ibu" class="form-select">
                                    <option value="">Pilih</option>
                                    <option value="Tidak bekerja">Tidak bekerja</option>
                                    <option value="Nelayan">Nelayan</option>
                                    <option value="Petani">Petani</option>
                                    <option value="Peternak">Peternak</option>
                                    <option value="PNS/TNI/POLRI">PNS/TNI/POLRI</option>
                                    <option value="Karyawan Swasta">Karyawan Swasta</option>
                                    <option value="Pedagang Kecil">Pedagang Kecil</option>
                                    <option value="Pedagang Besar">Pedagang Besar</option>
                                    <option value="Wiraswasta">Wiraswasta</option>
                                    <option value="Wirausaha">Wirausaha</option>
                                    <option value="Buruh">Buruh</option>
                                    <option value="Pensiunan">Pensiunan</option>
                                    <option value="Meninggal Dunia">Meninggal Dunia</option>
                                    <option value="Lain-lain">Lain-lain</option>
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['pekerjaan_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Penghasilan <span class="text-danger">*</span></label>
                                <select wire:model="penghasilan_ibu" class="form-select">
                                    <option value="">Pilih</option>
                                    <option value="<500.000"><500.000</option>
                                    <option value="500.000 - 999.999">500.000 - 999.999</option>
                                    <option value="1jt - 1.999.999">1jt - 1.999.999</option>
                                    <option value="2jt - 4.999.999">2jt - 4.999.999</option>
                                    <option value="5jt - 20jt">5jt - 20jt</option>
                                    <option value=">20jt">>20jt</option>
                                    <option value="Meninggal Dunia">Meninggal Dunia</option>
                                </select>
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['penghasilan_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Telepon <span class="text-danger">*</span></label>
                                <input type="text" wire:model="telepon_ibu" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['telepon_ibu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" wire:model="email_ibu" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

            <!-- Step 5: Data Wali -->
            <!--[if BLOCK]><![endif]--><?php if($currentStep === 5): ?>
                <div>
                    <div class="alert alert-info d-flex align-items-start mb-4">
                        <i class="bi bi-info-circle me-2 mt-1"></i>
                        <div>
                            <strong>Informasi:</strong> Bagian ini boleh dikosongkan jika peserta didik tidak tinggal bersama wali. Anda dapat langsung klik tombol "Lanjut" untuk melanjutkan ke step berikutnya.
                        </div>
                    </div>
                    
                    <h5 class="text-primary mb-3"><i class="bi bi-person-badge me-2"></i>Data Wali Murid <span class="text-muted">(Opsional)</span></h5>
                    
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label">Nama Wali</label>
                            <input type="text" wire:model="nama_wali_murid" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIK Wali</label>
                            <input type="text" wire:model="nik_wali_murid" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" wire:model="tanggal_lahir_wali" class="form-control">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" wire:model="tempat_lahir_wali" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Pendidikan</label>
                            <select wire:model="pendidikan_wali" class="form-select">
                                <option value="">Pilih</option>
                                <option value="Tidak Sekolah">Tidak Sekolah</option>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="D1">D1</option>
                                <option value="D2">D2</option>
                                <option value="D3">D3</option>
                                <option value="D4/S1">D4/S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Pekerjaan</label>
                            <select wire:model="pekerjaan_wali" class="form-select">
                                <option value="">Pilih</option>
                                <option value="Tidak Bekerja">Tidak Bekerja</option>
                                <option value="PNS">PNS</option>
                                <option value="TNI/Polri">TNI/Polri</option>
                                <option value="Guru/Dosen">Guru/Dosen</option>
                                <option value="Pegawai Swasta">Pegawai Swasta</option>
                                <option value="Wiraswasta">Wiraswasta</option>
                                <option value="Buruh">Buruh</option>
                                <option value="Petani">Petani</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Penghasilan</label>
                            <select wire:model="penghasilan_wali" class="form-select">
                                <option value="">Pilih</option>
                                <option value="< 1 juta"><1 juta</option>
                                <option value="1 - 2 juta">1 - 2 juta</option>
                                <option value="2 - 5 juta">2 - 5 juta</option>
                                <option value="5 - 10 juta">5 - 10 juta</option>
                                <option value="> 10 juta">>10 juta</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" wire:model="telepon_wali" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" wire:model="email_wali" class="form-control">
                        </div>
                    </div>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

            <!-- Step 6: Upload Berkas -->
            <!--[if BLOCK]><![endif]--><?php if($currentStep === 6): ?>
                <div>
                    <h5 class="text-primary mb-3"><i class="bi bi-file-earmark-arrow-up me-2"></i>Upload Berkas</h5>
                    <p class="text-muted small mb-4"><i class="bi bi-info-circle me-1"></i> Format file: JPG, PNG, PDF (Max 2MB per file)</p>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Akta Kelahiran <span class="text-danger">*</span></label>
                            <input type="file" wire:model="akta_kelahiran" accept="image/*,application/pdf" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['akta_kelahiran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <div wire:loading wire:target="akta_kelahiran" class="text-primary small mt-1">
                                <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kartu NISN <span class="text-danger">*</span></label>
                            <input type="file" wire:model="kartu_nisn" accept="image/*,application/pdf" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['kartu_nisn'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <div wire:loading wire:target="kartu_nisn" class="text-primary small mt-1">
                                <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kartu Keluarga <span class="text-danger">*</span></label>
                            <input type="file" wire:model="kartu_keluarga" accept="image/*,application/pdf" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['kartu_keluarga'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <div wire:loading wire:target="kartu_keluarga" class="text-primary small mt-1">
                                <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">KTP Orang Tua <span class="text-danger">*</span></label>
                            <input type="file" wire:model="ktp_ortu" accept="image/*,application/pdf" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['ktp_ortu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <div wire:loading wire:target="ktp_ortu" class="text-primary small mt-1">
                                <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ijazah <span class="text-danger">*</span></label>
                            <input type="file" wire:model="ijazah" accept="image/*,application/pdf" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['ijazah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <div wire:loading wire:target="ijazah" class="text-primary small mt-1">
                                <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rapor <span class="text-danger">*</span></label>
                            <input type="file" wire:model="rapor" accept="image/*,application/pdf" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['rapor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <div wire:loading wire:target="rapor" class="text-primary small mt-1">
                                <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pas Foto <span class="text-danger">*</span></label>
                            <input type="file" wire:model="pas_foto" accept="image/*" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['pas_foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <div wire:loading wire:target="pas_foto" class="text-primary small mt-1">
                                <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bukti pembayaran <span class="text-danger">*</span></label>
                            <input type="file" wire:model="bukti_pembayaran" accept="image/*" class="form-control">
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['bukti_pembayaran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            <div wire:loading wire:target="bukti_pembayaran" class="text-primary small mt-1">
                                <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                            </div>
                            <div class="py-1 px-2 mt-1 small">
                                Upload bukti pembayaran (BSI) 714-7844-152, Abdullah Nani
                            </div>

                        </div>

                        <!--[if BLOCK]><![endif]--><?php if($jenis_pendaftaran === 'Pindahan'): ?>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Surat Mutasi/Pindah <span class="text-danger">*</span></label>
                                <input type="file" wire:model="surat_mutasi_pindah" accept="image/*,application/pdf" class="form-control">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['surat_mutasi_pindah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                                <div wire:loading wire:target="surat_mutasi_pindah" class="text-primary small mt-1">
                                    <span class="spinner-border spinner-border-sm me-1"></span> Uploading...
                                </div>
                            </div>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </div>
                </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

            <!-- Navigation Buttons -->
            <div class="mt-4 d-flex justify-content-between">
                <!--[if BLOCK]><![endif]--><?php if($currentStep > 1): ?>
                    <button type="button" wire:click="previousStep" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Sebelumnya
                    </button>
                <?php else: ?>
                    <a href="<?php echo e(route('user.dashboard')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                <!--[if BLOCK]><![endif]--><?php if($currentStep < $totalSteps): ?>
                    <button type="submit" class="btn btn-primary">
                        Selanjutnya <i class="bi bi-arrow-right"></i>
                    </button>
                <?php else: ?>
                    <button type="submit" class="btn btn-success" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">
                            <i class="bi bi-check-circle"></i> Simpan Pendaftaran
                        </span>
                        <span wire:loading wire:target="submit">
                            <span class="spinner-border spinner-border-sm me-2"></span>
                            Menyimpan...
                        </span>
                    </button>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('livewire:initialized', () => {
        // Handle registration complete (backup redirect if Livewire redirect fails)
        Livewire.on('registration-complete', (event) => {
            console.log('✓ Registration complete event received', event);
            console.log('→ Forcing redirect to:', event.redirectUrl);
            
            // Force redirect immediately
            window.location.href = event.redirectUrl;
        });
        
        // Handle error
        Livewire.on('registration-error', (event) => {
            console.error('✗ Registration error:', event.message);
            
            // Show error message
            if (typeof showToast === 'function') {
                showToast(event.message, 'error');
            } else {
                alert('ERROR: ' + event.message);
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/livewire/registration-wizard.blade.php ENDPATH**/ ?>