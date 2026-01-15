<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SPMB Mush'ab Bin Umair Islamic School</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#1D8436', dark: '#146C2A' },
                        secondary: { DEFAULT: '#0F4A1E' },
                        accent: { DEFAULT: '#F3C010' },
                        danger: { DEFAULT: '#D41D2C' }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>
    
    <style>
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 150ms cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }
        
        .btn-danger {
            background-color: #D41D2C;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #B31824;
        }
        
        .input-field {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: all 150ms;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #D41D2C;
            box-shadow: 0 0 0 3px rgba(212, 29, 44, 0.1);
        }
        
        .input-field.is-invalid {
            border-color: #D41D2C;
        }
        
        .input-field.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(212, 29, 44, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-danger/5 to-accent/5 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl w-full">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="grid md:grid-cols-2">
                <!-- Left Side - Image/Info -->
                <div class="hidden md:block bg-gradient-to-br from-danger to-secondary p-12 text-white">
                    <div class="h-full flex flex-col justify-center">
                        <div class="mb-8">
                            <img src="<?php echo e(asset('images/logo SPMB MBU.png')); ?>" alt="SPMB Logo" class="w-full max-w-md mx-auto" onerror="this.src='https://via.placeholder.com/400x200?text=SPMB+MBU'">
                        </div>
                        <h2 class="text-3xl font-bold mb-4">Bergabunglah Bersama Kami!</h2>
                        <p class="text-lg opacity-90 mb-6">
                            Daftar sekarang dan mulai perjalanan pendidikan Islami Anda
                        </p>
                        <div class="space-y-4 bg-white/10 backdrop-blur-sm rounded-xl p-6">
                            <h3 class="font-bold text-accent mb-3">Keuntungan Mendaftar:</h3>
                            <ul class="space-y-3">
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-accent mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Pendaftaran lebih cepat & mudah</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-accent mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Pantau status pendaftaran real-time</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-accent mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Upload dokumen secara online</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-accent mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Notifikasi otomatis setiap tahap</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Form -->
                <div class="p-8 md:p-12">
                    <!-- Logo & Back to Home -->
                    <div class="mb-8">
                        <a href="<?php echo e(route('welcome')); ?>" class="flex items-center gap-3 mb-6 hover:opacity-80 transition">
                            <img src="<?php echo e(asset('images/logo MBU web (4).png')); ?>" alt="Logo MBU" class="h-12 w-12 rounded-full border-2 border-accent" onerror="this.style.display='none'">
                            <div class="flex flex-col">
                                <span class="text-xs font-medium uppercase tracking-wider text-accent">MUSH'AB BIN UMAIR</span>
                                <span class="text-sm font-semibold text-secondary">ISLAMIC SCHOOL</span>
                            </div>
                        </a>
                        <h1 class="text-4xl font-bold text-secondary mb-2">Daftar Akun Baru</h1>
                        <p class="text-gray-600">Isi data diri Anda untuk membuat akun pendaftaran</p>
                    </div>

                    <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-5">
                        <?php echo csrf_field(); ?>
                        
                        <div>
                            <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                            <input 
                                type="text" 
                                name="nama" 
                                id="nama"
                                class="input-field <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                placeholder="Masukkan nama lengkap" 
                                value="<?php echo e(old('nama')); ?>" 
                                required 
                                autofocus
                            >
                            <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-danger"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email"
                                class="input-field <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                placeholder="nama@email.com" 
                                value="<?php echo e(old('email')); ?>" 
                                required
                            >
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-danger"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                id="password"
                                class="input-field <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="Minimal 8 karakter" 
                                required
                            >
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-sm text-danger"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                id="password_confirmation"
                                class="input-field"
                                placeholder="Ulangi password" 
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-danger w-full text-lg mt-6">
                            Daftar Sekarang
                        </button>
                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-gray-600">
                            Sudah punya akun? 
                            <a href="<?php echo e(route('login')); ?>" class="font-semibold text-danger hover:text-danger/80">
                                Masuk di sini
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/auth/register.blade.php ENDPATH**/ ?>