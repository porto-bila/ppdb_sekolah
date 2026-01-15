<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SPMB Mush'ab Bin Umair Islamic School</title>
    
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
        
        .btn-primary {
            background-color: #1D8436;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #146C2A;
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
            border-color: #1D8436;
            box-shadow: 0 0 0 3px rgba(29, 132, 54, 0.1);
        }
        
        .input-field.is-invalid {
            border-color: #D41D2C;
        }
        
        .input-field.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(212, 29, 44, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-primary/5 to-accent/5 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden p-8 md:p-12">
            <!-- Logo & Back to Home -->
            <div class="mb-8 text-center">
                <a href="{{ route('welcome') }}" class="inline-flex items-center gap-3 mb-6 hover:opacity-80 transition">
                    <img src="{{ asset('images/logo MBU web (4).png') }}" alt="Logo MBU" class="h-12 w-12 rounded-full border-2 border-accent" onerror="this.style.display='none'">
                    <div class="flex flex-col text-left">
                        <span class="text-xs font-medium uppercase tracking-wider text-accent">MUSH'AB BIN UMAIR</span>
                        <span class="text-sm font-semibold text-secondary">ISLAMIC SCHOOL</span>
                    </div>
                </a>
                <h1 class="text-3xl font-bold text-secondary mb-2">Lupa Password?</h1>
                <p class="text-gray-600">Tidak masalah! Masukkan email Anda dan kami akan mengirimkan link untuk reset password</p>
            </div>

            @if (session('status'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email"
                        class="input-field @error('email') is-invalid @enderror" 
                        placeholder="nama@email.com" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus
                    >
                    @error('email')
                        <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-full text-lg">
                    Kirim Link Reset Password
                </button>
            </form>

            <div class="mt-8 text-center space-y-2">
                <p class="text-gray-600">
                    <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-primary-dark">
                        ← Kembali ke Login
                    </a>
                </p>
                <p class="text-gray-600">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-semibold text-primary hover:text-primary-dark">
                        Daftar Sekarang
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
