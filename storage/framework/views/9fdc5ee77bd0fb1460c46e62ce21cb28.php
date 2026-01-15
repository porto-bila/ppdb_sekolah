<!DOCTYPE html>
<html lang="id" class=""> <!-- Kelas 'dark' akan ditambahkan di sini oleh Alpine.js -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPMB Mush'ab Bin Umair Islamic School</title>
    
    <!-- Impor Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    
    <!-- Link ke CSS yang dihasilkan oleh Tailwind -->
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
                    }
                }
            }
        }
    </script>
</head>
<body 
  
>
    <!-- ===== HEADER & NAVIGASI ===== -->
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>portoan tailwind</title>
    <link
      rel="shortcut icon"
      href="https://i.pinimg.com/736x/58/60/b0/5860b08cb8aab4c09a092ef42f63f33f.jpg"
      type="image/x-icon"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Federant&display=swap"
      rel="stylesheet"
    />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <style>
    .font-1 {
      font-family: "Federant", serif;
    }
    
    /* Custom Button Styles */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.5rem 1rem;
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
      border: 1px solid transparent;
    }
    
    .btn-danger:hover {
      background-color: #B31824;
    }
    
    .btn-danger:focus-visible {
      outline: 2px solid #D41D2C;
      outline-offset: 2px;
    }
    
    .btn-primary {
      background-color: #1D8436;
      color: white;
      border: 1px solid transparent;
    }
    
    .btn-primary:hover {
      background-color: #146C2A;
    }
    
    .btn-outline {
      background-color: transparent;
      border: 2px solid currentColor;
    }
    
    .btn-outline.btn-primary {
      color: #1D8436;
      border-color: #1D8436;
    }
    
    .btn-outline.btn-primary:hover {
      background-color: #1D8436;
      color: white;
    }
    
    .btn-accent {
      background-color: #F3C010;
      color: #0F4A1E;
      border: 1px solid transparent;
    }
    
    .btn-accent:hover {
      background-color: #D4A309;
    }
    
    /* Card Styles */
    .card {
      background-color: white;
      border-radius: 0.75rem;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      overflow: hidden;
    }
    
    .card-body {
      padding: 1.5rem;
    }
    
    .card-title {
      font-weight: 700;
      font-size: 1.25rem;
      margin-bottom: 0.5rem;
    }
    
  </style>
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    rel="stylesheet"
  />
  <body>
    <!-- aria untuk disabilitas -->
    <nav
      class="sticky top-0 z-50 bg-secondary/95 backdrop-blur border-b border-white"
      aria-label="primary"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- untuk menu laptop -->
        <div class="flex items-center justify-between h-16">
          <!-- kenapa di tanda petik ada # biar rapih aja codingannya -->
          <!-- xl = 20px -->
          <!-- uppercase untuk capslook / gedein huruf -->
          <a href="<?php echo e(route('welcome')); ?>" class="flex items-center gap-3">
                <img src="<?php echo e(asset('images/logo MBU web (4).png')); ?>" alt="Logo MBU" class="h-10 w-10 rounded-full border-2 border-accent" onerror="this.style.display='none'">
                <div class="flex flex-col">
                    <span class="text-xs font-medium uppercase tracking-wider text-accent">MUSH'AB BIN UMAIR</span>
                    <span class="text-sm font-semibold text-white">ISLAMIC SCHOOL</span>
                </div>
            </a>

          <button
            id="hamburger"
            class="md:hidden p-2 mt-1 rounded hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-orange-500"
            aria-expanded="false"
            aria-controls="main-menu"
            aria-label="Toggle menu"
          >
            <svg
              id="icon-open"
              xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              />
            </svg>
            <svg
              id="icon-close"
              xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6 hidden"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
          <div id="main menu" class="hidden md:flex md:items-center md:gap-2">
            <div
              class="flex flex-col md:flex-row md:items-center md:gap-2 text-right md:text-left"
            >
              <a
                href="#pendaftaran"
                class="px-3 py-2 text-slate-200 hover:text-[#ffd737] uppercase font-jay font-bold"
                >Pendaftaran</a
              >
              <a
                href="#Program"
                class="px-3 py-2 text-slate-200 hover:text-[#ffd737] uppercase font-jay font-bold"
                >Program</a
              >
              <a
                href="#mekanisme"
                class="px-3 py-2 text-slate-200 hover:text-[#ffd737] uppercase font-jay font-bold"
                >Mekanisme</a
              >
            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->role === 'admin'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-danger ml-2 py-2! px-4! text-sm shadow-red-500/50">DASHBOARD</a>
                <?php else: ?>
                    <a href="<?php echo e(route('user.dashboard')); ?>" class="btn btn-danger ml-2 py-2! px-4! text-sm shadow-red-500/50">DASHBOARD</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-danger ml-2 py-2! px-4! text-sm shadow-red-500/50">REGISTER NOW</a>
            <?php endif; ?>
            </div>
          </div>
          <!-- menu untuk hp -->
          <div
            id="mobile-panel"
            class="md:hidden hidden border-t border-slate-800 py-2"
          >
           <a
                href="#pendaftaran"
                class="px-3 py-2 text-slate-200 hover:text-[#ffd737] uppercase font-jay font-bold"
                >Pendaftaran</a
              >
            <a
                href="#Program"
                class="px-3 py-2 text-slate-200 hover:text-[#ffd737] uppercase font-jay font-bold"
                >Program</a
              >
            <a
                href="#mekanisme"
                class="px-3 py-2 text-slate-200 hover:text-[#ffd737] uppercase font-jay font-bold"
                >Mekanisme</a
              >
            
            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->role === 'admin'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-danger ml-2 py-2! px-4! text-sm shadow-red-500/50">DASHBOARD</a>
                <?php else: ?>
                    <a href="<?php echo e(route('user.dashboard')); ?>" class="btn btn-danger ml-2 py-2! px-4! text-sm shadow-red-500/50">DASHBOARD</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-primary ml-2 py-2! px-4! text-sm shadow-green-500/50">LOGIN</a>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-danger ml-2 py-2! px-4! text-sm shadow-red-500/50">REGISTER NOW</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
      ).matches;
      AOS.init({
        duration: reduceMotion ? 0 : 600,
        once: true,
      });

      const btn = document.getElementById("hamburger");
      const iconOpen = document.getElementById("icon-open");
      const iconClose = document.getElementById("icon-close");
      const menu = document.getElementById("main-menu");
      const panel = document.getElementById("mobile-panel");

      btn?.addEventListener("click", () => {
        const expanded = btn.getAttribute("aria-expanded") === "true";
        btn.setAttribute("aria-expanded", String(!expanded));
        iconOpen.classList.toggle("hidden");
        iconClose.classList.toggle("hidden");
        panel.classList.toggle("hidden");
      });

      panel?.querySelectorAll("a").forEach((a) => {
        a.addEventListener("click", () => {
          btn.setAttribute("aria-expanded", "false");
          iconOpen.classList.remove("hidden");
          iconClose.classList.add("hidden");
          panel.classList.add("hidden");
        });
      });
    </script>

    <!-- ===== MAIN CONTENT ===== -->
    <!-- <main class="container mx-auto max-w-7xl px-4 py-8 md:py-12"> -->
        
        <!-- Judul Utama (SPMB) -->
        <section class="text-center">

            <img src="<?php echo e(asset('images/logo SPMB MBU.png')); ?>" alt="logo SPMB" class="" onerror="this.src='https://via.placeholder.com/800x300?text=SPMB+MBU'">
            
            <?php if(auth()->guard()->check()): ?>
                <?php if(auth()->user()->role === 'admin'): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-danger mt-6 transform px-8 py-4 text-lg font-bold shadow-red-500/50 transition hover:scale-105">DASHBOARD ADMIN</a>
                <?php else: ?>
                    <a href="<?php echo e(route('user.registration')); ?>" class="btn btn-danger mt-6 transform px-8 py-4 text-lg font-bold shadow-red-500/50 transition hover:scale-105">MULAI PENDAFTARAN</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-danger mt-6 transform px-8 py-4 text-lg font-bold shadow-red-500/50 transition hover:scale-105">REGISTER NOW</a>
            <?php endif; ?>
        </section>


        <!-- Stats Bar -->
            <!-- ===== Stats Bar (dengan Animasi Counter) ===== -->
    <section class="mt-12 rounded-xl bg-secondary p-6 text-white shadow-lg dark:bg-secondary/90">
        <p class="text-lg font-semibold text-accent text-center alert-info rounded-none w-full">
           PPDB TAHUN AJARAN 2026/2027
        </p>
        <div class="grid items-center gap-3 md:grid-cols-2 py-4 ">
            
            <!-- Counter 1 -->
            <div 
                class="text-center" 
                x-data="{ count: 0, target: 57 }" 
                x-init="let i = 0; const update = () => { if (i < target) { i = Math.min(i + Math.ceil((target - i) / 15), target); count = i; setTimeout(update, 30); } }; update();"
            >
                <p class="text-sm uppercase tracking-wide text-accent">Total Siswa Aktif</p>
                <p class="text-4xl font-bold" x-text="count">0</p>
            </div>
            <!-- Counter 2 -->
            <div 
                class="text-center" 
                x-data="{ count: 0, target: 30 }" 
                x-init="let i = 0; const update = () => { if (i < target) { i = Math.min(i + Math.ceil((target - i) / 15), target); count = i; setTimeout(update, 30); } }; update();"
            >
                <p class="text-sm uppercase tracking-wide text-accent">TOTAL ALUMNI</p>
                <p class="text-4xl font-bold" x-text="count">0</p>
            </div>
            
        </div>
        <!-- Ikon Media Sosial -->
        <div class="mt-6 flex items-center justify-center gap-4 border-t border-white/20 pt-4">
            <span class="text-sm font-medium text-white/80">Info lebih lanjut:</span>
            <!-- ... Ikon media sosial tetap sama ... -->
            <a href="#" class="rounded-full bg-white/20 p-2 transition hover:bg-accent hover:text-secondary" aria-label="Facebook">
                <!-- Icon: Facebook -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="#" class="rounded-full bg-white/20 p-2 transition hover:bg-accent hover:text-secondary" aria-label="Instagram">
                <!-- Icon: Instagram -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
            </a>
            <a href="#" class="rounded-full bg-white/20 p-2 transition hover:bg-accent hover:text-secondary" aria-label="WhatsApp">
                <!-- Icon: WhatsApp -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </a>
            
        </div>
    </section>


        <!-- Section: Pendaftaran -->
        <section id="pendaftaran" class="mt-16">
            <div class="text-center">
                <h2 class="mt-1 text-5xl font-bold text-primary dark:text-dark-primary">JENJANG PENDIDIKAN</h2> <br>
                <p class="font-medium uppercase tracking-wider text-neutral dark:text-neutral-dark">MUSH’AB BIN ‘UMAIR QUR’ANIC ISLAMIC SCHOOL</p>
            </div>
            
            <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-2">
                <!-- Card SMP ISLAM -->
                <div class="card transform transition duration-300 hover:scale-[1.02] hover:shadow-2xl">
                    <div class="card-body">
                        <div class="flex items-center gap-4">
                            <img src="https://placehold.co/64x64/0F4A1E/FFFFFF?text=SMP" alt="Logo SD" class="h-16 w-16 rounded-lg">
                            <div>
                                <h3 class="card-title text-3xl">SMP TAHFIDZ</h3>
                                <p class="text-neutral/80 dark:text-neutral-dark/80">Sekolah Menegah Pertama 3 Tahun</p>
                            </div>
                        </div>
                        <ul class="mt-6 list-inside list-disc space-y-2 text-neutral dark:text-neutral-dark">
                            <li>Jenjang SMP TAHFIDZ selama 3 tahun untuk lulusan SD/sederajat.</li>
                            <li>Kurikulum SMP TAHFIDZ Mush'ab Bin 'Umair menginduk ke Kemendikbud atau Diknas, menyelenggarakan pendidikan dengan perpaduan antara Kurikulum Pendidikan Nasional dengan kurikulum Mush'ab Bin 'Umair yang berbasis pada Penanaman Aqidah Shahihah sesuai pemahaman Ahlus sunnah wal jama’ah.</li>
                            <li>Setiap peserta didik SMP TAHFIDZ Mush'ab Bin 'Umair akan memperoleh Ijazah Jenjang SMP Sah Negara & Ijazah SMP Mush'ab Bin 'Umair Serta 3 Ijazah Pendukung yaitu : Ijazah Itqan Hafalan Al - Qur'an , Ijazah Hadist Arbain An - Nawawiyah , Ijazah Matan Tholibul Ilmi. </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Card SMA ISLAM -->
                <div class="card transform transition duration-300 hover:scale-[1.02] hover:shadow-2xl">
                    <div class="card-body">
                        <div class="flex items-center gap-4">
                            <img src="https://placehold.co/64x64/0F4A1E/FFFFFF?text=SMA" alt="Logo SMP" class="h-16 w-16 rounded-lg">
                            <div>
                                <h3 class="card-title text-3xl text-secondary dark:text-primary-light">SMA ISLAM</h3>
                                <p class="text-neutral/80 dark:text-neutral-dark/80">Sekolah Menegah Atas 3 Tahun</p>
                            </div>
                        </div>
                        <ul class="mt-6 list-inside list-disc space-y-2 text-neutral dark:text-neutral-dark">
                            <li>Jenjang SMA TAHFIDZ selama 3 tahun untuk lulusan SMP/sederajat.</li>
                            <li>Kurikulum SMA TAHFIDZ Mush'ab Bin 'Umair menginduk ke Kemendikbud atau Diknas, menyelenggarakan pendidikan dengan perpaduan antara Kurikulum Pendidikan Nasional dengan kurikulum Mush'ab Bin 'Umair yang berbasis pada Penanaman Aqidah Shahihah sesuai pemahaman Ahlus sunnah wal jama’ah.</li>
                            <li>Setiap peserta didik SMA TAHFIDZ Mush'ab Bin 'Umair akan memperoleh Ijazah Jenjang SMA Sah Negara & Ijazah SMA Mush'ab Bin 'Umair Serta 3 Ijazah Pendukung yaitu : Ijazah Itqan Hafalan Al - Qur'an , Ijazah Hadist Arbain An - Nawawiyah , Ijazah Matan Tholibul Ilmi.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Bar -->
        <!-- ===== Stats Bar (dengan Animasi Counter) ===== -->
    <section class="mt-12 rounded-xl bg-secondary p-6 text-white shadow-lg dark:bg-secondary/90">
        <div class="text-lg font-semibold text-accent text-center  alert-info mt-10 p-4 rounded-xl w-full">
           <h1 class="text-5xl" >PENDAFTARAN</h1>
           <h1>PESERTA DIDIK BARU & PINDAHAN SMP & SMA</h1>
           <p>tahun ajaran 2026-2027</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 items-center gap-6 justify-center w-full mx-auto text-center  ">
            <!-- Counter 1 -->
            <div 
                class="text-center" 
                x-data="{ count: 0, target: 15 }" 
                x-init="let i = 0; const update = () => { if (i < target) { i = Math.min(i + Math.ceil((target - i) / 15), target); count = i; setTimeout(update, 30); } }; update();"
            >
                <p class="text-sm uppercase tracking-wide text-accent">SMP TAHFIZH FULL DAY</p>
                <p class="text-4xl font-bold" x-text="count">0</p>
            </div>
            <!-- Counter 2 -->
            <div 
                class="text-center" 
                x-data="{ count: 0, target: 15 }" 
                x-init="let i = 0; const update = () => { if (i < target) { i = Math.min(i + Math.ceil((target - i) / 15), target); count = i; setTimeout(update, 30); } }; update();"
            >
                <p class="text-sm uppercase tracking-wide text-accent">SMA TAHFIZH FULL DAY</p>
                <p class="text-4xl font-bold" x-text="count">0</p>
            </div>
            <!-- Counter 3 -->
            <div 
                class="text-center" 
                x-data="{ count: 0, target: 20 }" 
                x-init="let i = 0; const update = () => { if (i < target) { i = Math.min(i + Math.ceil((target - i) / 15), target); count = i; setTimeout(update, 30); } }; update();"
            >
                <p class="text-sm uppercase tracking-wide text-accent">SMA BOARDING SCHOOL</p>
                <p class="text-4xl font-bold" x-text="count">0</p>
            </div>
        </div>
        <!-- Ikon Media Sosial -->
        <div class="mt-6 flex items-center justify-center gap-4 border-t border-white/20 pt-4">
            <span class="text-sm font-medium text-white/80">Info lebih lanjut:</span>
            <!-- ... Ikon media sosial tetap sama ... -->
            <a href="#" class="rounded-full bg-white/20 p-2 transition hover:bg-accent hover:text-secondary" aria-label="Facebook">
                <!-- Icon: Facebook -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="#" class="rounded-full bg-white/20 p-2 transition hover:bg-accent hover:text-secondary" aria-label="Instagram">
                <!-- Icon: Instagram -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
            </a>
            <a href="#" class="rounded-full bg-white/20 p-2 transition hover:bg-accent hover:text-secondary" aria-label="WhatsApp">
                <!-- Icon: WhatsApp -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </a>
            
        </div>
    </section>


        <!-- Section: Program Pendidikan -->
         
                <!-- Section: Pendaftaran -->

           <!-- [BARU] Sub-section About & YouTube -->
                 <main class="container mx-auto max-w-7xl px-4 py-8 md:py-12">
            <div class="mt-16 grid grid-cols-1 items-center gap-8 md:grid-cols-2">
                
                <!-- Kolom About -->
                <div>
                    <h3 class="text-3xl font-bold text-primary dark:text-dark-primary">Tentang Kami</h3>
                    <p class="mt-4 text-neutral/80 dark:text-neutral-dark/80">
                        SMP -SMA TAHFIDZ MUSHAB BIN UMAIR QURANIC SEMI - BOARDING SCHOOL merupakan lembaga pendidikan Islam berbasis Perpaduan antara Rumah Tahfidz & Sekolah Formal di Kabupaten Bogor, Jawa Barat di bawah naungan Yayasan Darul Anifams Purab Al - Khairiyyah , yang selaras dengan bingkai risalah dakwah ahlusssunnah wal jama’ah.
                        SMP -SMA TAHFIDZ MUSHAB BIN UMAIR QURANIC SEMI - BOARDING SCHOOL memadukan antara tahfizh Alquran, kurikulum pendidikan nasional (diknas), dan Pelajaran Diniyyah ( agama ) serta sistem pembelajaran yang terbagi menjadi dua KBM formal dan KBM Semi - Boarding.
                        maka dari itu , Insya Allah kami berupaya untuk membantu para orang tua yang ingin
                        mewujudkan harapannya dengan program unggulan dan terget pendidikan yang telah di
                        tetapkan .
                    </p>
                    <p class="mt-3 text-neutral/80 dark:text-neutral-dark/80">
                         secara simultan berusaha membentuk para siswa siswi untuk menjadi kader umat Islam dengan bekal iman yang kuat, akhlak yang baik, hafal Alquran dan Hadits, faham dan mampu mengaplikasikan ilmu-ilmu syar’i dengan benar, serta mampu dalam mata pelajaran umum
                    </p>
                    <button class="btn btn-outline mt-6">
                        Selengkapnya
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>
                <!-- Kolom YouTube -->
                <div>
                    <!-- Wrapper untuk Responsive Embed 16:9 -->
                    <div class="relative overflow-hidden rounded-lg shadow-lg" style="padding-top: 56.25%;"> 
                    <iframe 
                        class="absolute inset-0 h-full w-full" 
                        src="https://www.youtube.com/embed/rLP1w89Qg3o" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                    </div>
                </div>
            </div>
            </main>


             <!-- [BARU] Sub-section Kuota Pendaftaran -->
            <main class="container mx-auto max-w-7xl px-4 py-8 md:py-12">
            <div class="mt-16">
    <div class="text-center">
        <h3 class="text-3xl font-bold text-primary dark:text-dark-primary">PROGRAM PENDIDIKAN</h3>
        <P>MUSH’AB BIN ‘UMAIR QUR’ANIC ISLAMIC SCHOOL</P>
    </div>

    <!-- card kouta 1 -->

    <section id="persyaratan" class="mt-16 w-full">
  <div class="flex flex-col gap-10 items-center w-full">
    
    <!-- Card 1 -->
    <div class="card w-full  flex flex-col md:flex-row items-center gap-6 shadow-lg  rounded-xl overflow-hidden">
      <div class="md:w-1/3">
        <img 
          src="<?php echo e(asset('images/JAM.PNG')); ?>" 
          alt="Foto Program Tahfizh"
          class=" h-64 object-cover" onerror="this.src='https://via.placeholder.com/400x300'"
        >
      </div>

      <div class="md:w-2/3 p-6">
        <p class="text-3xl font-bold text-primary">PROGRAM TAHFIZH SEMI BOARDING SCHOOL</p>
        <h4 class="text-xl font-bold text-secondary">UNTUK JENJANG SMP - SMA</h4>
        <p class="text-sm font-medium text-neutral mt-2">07:15-16:00 WIB</p>

        <ul class="mt-4 list-disc list-inside text-neutral">
          <li>Jenjang SMA TAHFIDZ selama 3 tahun untuk lulusan SMP/sederajat.</li>
          <li>Kurikulum SMA TAHFIDZ Mush'ab Bin 'Umair menginduk ke Kemendikbud atau Diknas, menyelenggarakan pendidikan dengan perpaduan antara Kurikulum Pendidikan Nasional dengan kurikulum Mush'ab Bin 'Umair yang berbasis pada Penanaman Aqidah Shahihah sesuai pemahaman Ahlus sunnah wal jama’ah.</li>
          <li>Setiap peserta didik SMA TAHFIDZ Mush'ab Bin 'Umair akan memperoleh Ijazah Jenjang SMA Sah Negara & Ijazah SMA Mush'ab Bin 'Umair Serta 3 Ijazah Pendukung yaitu : Ijazah Itqan Hafalan Al - Qur'an , Ijazah Hadist Arbain An - Nawawiyah , Ijazah Matan Tholibul Ilmi.</li>
        </ul>

        <div class="mt-6 flex flex-wrap gap-4">
          <a href="#" class="btn btn-outline btn-primary">Read More</a>
          <?php if(auth()->guard()->check()): ?>
              <a href="<?php echo e(route('user.registration')); ?>" class="btn btn-accent">Registrasi Now</a>
          <?php else: ?>
              <a href="<?php echo e(route('register')); ?>" class="btn btn-accent">Registrasi Now</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- card 2 -->
    <div class="card w-full  flex flex-col md:flex-row items-center gap-6 shadow-lg  rounded-xl overflow-hidden">
       <div class="md:w-2/3 p-6">
        <p class="text-3xl font-bold text-primary">PROGRAM TAHFIZH  SEMI BOARDING SCHOOL</p>
        <h4 class="text-xl font-bold text-secondary">UNTUK JENJANG SMP - SMA</h4>
        <p class="text-sm font-medium text-neutral mt-2">07:15-20:00 WIB</p>

        <ul class="mt-4 list-disc list-inside text-neutral">
          <li>Jenjang SMA TAHFIDZ selama 3 tahun untuk lulusan SMP/sederajat.</li>
          <li>Kurikulum SMA TAHFIDZ Mush'ab Bin 'Umair menginduk ke Kemendikbud atau Diknas, menyelenggarakan pendidikan dengan perpaduan antara Kurikulum Pendidikan Nasional dengan kurikulum Mush'ab Bin 'Umair yang berbasis pada Penanaman Aqidah Shahihah sesuai pemahaman Ahlus sunnah wal jama’ah.</li>
          <li>Setiap peserta didik SMA TAHFIDZ Mush'ab Bin 'Umair akan memperoleh Ijazah Jenjang SMA Sah Negara & Ijazah SMA Mush'ab Bin 'Umair Serta 3 Ijazah Pendukung yaitu : Ijazah Itqan Hafalan Al - Qur'an , Ijazah Hadist Arbain An - Nawawiyah , Ijazah Matan Tholibul Ilmi.</li>
        </ul>

        <div class="mt-6 flex flex-wrap gap-4">
          <a href="#" class="btn btn-outline btn-primary">Read More</a>
          <?php if(auth()->guard()->check()): ?>
              <a href="<?php echo e(route('user.registration')); ?>" class="btn btn-accent">Registrasi Now</a>
          <?php else: ?>
              <a href="<?php echo e(route('register')); ?>" class="btn btn-accent">Registrasi Now</a>
          <?php endif; ?>
        </div>
      </div>

      <div class="md:w-1/4 ml-40">
        <img 
          src="<?php echo e(asset('images/rumah.PNG')); ?>" 
          alt="Foto Program Tahfizh"
          class=" h-64 object-cover" onerror="this.src='https://via.placeholder.com/400x300'"
        >
      </div>

     
    </div>

    <!-- card 3 -->
     <div class="card w-full  flex flex-col md:flex-row items-center gap-6 shadow-lg  rounded-xl overflow-hidden">
      <div class="md:w-1/3">
        <img 
          src="<?php echo e(asset('images/logo_mbu_biasa.PNG')); ?>" onerror="this.src='https://via.placeholder.com/400x300'" 
          alt="Foto Program Tahfizh"
          class=" h-64 object-cover"
        >
      </div>

      <div class="md:w-2/3 p-6">
        <p class="text-3xl font-bold text-primary">PROGRAM TAHFIZH  BOARDING DAY</p>
        <h4 class="text-xl font-bold text-secondary">UNTUK JENJANG SMP - SMA</h4>
        <p class="text-sm font-medium text-neutral mt-2">07:15 WIB HARI JUMAT - 11:00 WIB SABTU</p>

        <ul class="mt-4 list-disc list-inside text-neutral">
          <li>Jenjang SMA TAHFIDZ selama 3 tahun untuk lulusan SMP/sederajat.</li>
          <li>Kurikulum SMA TAHFIDZ Mush'ab Bin 'Umair menginduk ke Kemendikbud atau Diknas, menyelenggarakan pendidikan dengan perpaduan antara Kurikulum Pendidikan Nasional dengan kurikulum Mush'ab Bin 'Umair yang berbasis pada Penanaman Aqidah Shahihah sesuai pemahaman Ahlus sunnah wal jama’ah.</li>
          <li>Setiap peserta didik SMA TAHFIDZ Mush'ab Bin 'Umair akan memperoleh Ijazah Jenjang SMA Sah Negara & Ijazah SMA Mush'ab Bin 'Umair Serta 3 Ijazah Pendukung yaitu : Ijazah Itqan Hafalan Al - Qur'an , Ijazah Hadist Arbain An - Nawawiyah , Ijazah Matan Tholibul Ilmi.</li>
        </ul>

        <div class="mt-6 flex flex-wrap gap-4">
          <a href="#" class="btn btn-outline btn-primary">Read More</a>
          <?php if(auth()->guard()->check()): ?>
              <a href="<?php echo e(route('user.registration')); ?>" class="btn btn-accent">Registrasi Now</a>
          <?php else: ?>
              <a href="<?php echo e(route('register')); ?>" class="btn btn-accent">Registrasi Now</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- card 4 -->
     <div class="card w-full  flex flex-col md:flex-row items-center gap-6 shadow-lg  rounded-xl overflow-hidden">
      <div class="md:w-2/3 p-6">
        <p class="text-3xl font-bold text-primary">PROGRAM TAHFIZH  BOARDING SCHOOL</p>
        <h4 class="text-xl font-bold text-secondary">UNTUK JENJANG SMA</h4>
        <p class="text-sm font-medium text-neutral mt-2"> 1 TAHUN AJARAN ( BOARDING )</p>

        <ul class="mt-4 list-disc list-inside text-neutral">
          <li>Jenjang SMA TAHFIDZ selama 3 tahun untuk lulusan SMP/sederajat.</li>
          <li>Kurikulum SMA TAHFIDZ Mush'ab Bin 'Umair menginduk ke Kemendikbud atau Diknas, menyelenggarakan pendidikan dengan perpaduan antara Kurikulum Pendidikan Nasional dengan kurikulum Mush'ab Bin 'Umair yang berbasis pada Penanaman Aqidah Shahihah sesuai pemahaman Ahlus sunnah wal jama’ah.</li>
          <li>Setiap peserta didik SMA TAHFIDZ Mush'ab Bin 'Umair akan memperoleh Ijazah Jenjang SMA Sah Negara & Ijazah SMA Mush'ab Bin 'Umair Serta 3 Ijazah Pendukung yaitu : Ijazah Itqan Hafalan Al - Qur'an , Ijazah Hadist Arbain An - Nawawiyah , Ijazah Matan Tholibul Ilmi.</li>
        </ul>

        <div class="mt-6 flex flex-wrap gap-4">
          <a href="#" class="btn btn-outline btn-primary">Read More</a>
          <?php if(auth()->guard()->check()): ?>
              <a href="<?php echo e(route('user.registration')); ?>" class="btn btn-accent">Registrasi Now</a>
          <?php else: ?>
              <a href="<?php echo e(route('register')); ?>" class="btn btn-accent">Registrasi Now</a>
          <?php endif; ?>
        </div>
      </div>
      
      <div class="md:w-1/4 ml-40">
        <img 
          src="<?php echo e(asset('images/logo_mbu_biasa.PNG')); ?>" onerror="this.src='https://via.placeholder.com/400x300'" 
          alt="Foto Program Tahfizh"
          class=" h-64 object-cover"
        >
      </div>

      
    </div>
  </div>
  </main>
</section>


        <!-- Section: Persyaratan -->
         <main class="container mx-auto max-w-7xl px-4 py-8 md:py-12">
        <section id="persyaratan" class="mt-16">
            <div class="text-center">
                <h2 class="mt-1 text-5xl font-bold text-primary dark:text-dark-primary">PERSYARATAN PENDAFTARAN</h2> <br>
                <p class="font-medium uppercase tracking-wider text-neutral dark:text-neutral-dark">MUSH’AB BIN ‘UMAIR QUR’ANIC ISLAMIC SCHOOL</p>
            </div>
            
            <div class="card mt-10  mx-auto">
                <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                    
                    <!-- Daftar Persyaratan -->
                    
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">KARTU NISN</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">AKTA KELAHIRAN (Scan/Fotokopi)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">KARTU KELUARGA (Scan/Fotokopi)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">KTP ORANG TUA / WALI MURID (Scan/Fotokopi)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">SKHUN / IJAZAH (Khusus SMP/SMA)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">RAPOR 4 SEMESTER TERAKHIR (Mutasi)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">SCAN SURAT PAKTA INTEGRITAS</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">SURAT KETERANGAN KESEHATAN</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">PAS FOTO 3x4 (Background Merah)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">MENYANGGUPI PEMBAYARAN</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">KONFIRMASI PEMBAYARAN</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-dark-primary/10 dark:text-dark-primary">
                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span class="font-medium text-neutral dark:text-neutral-dark">SCAN SURAT PERYATAAN KELAKUAN BAIK</span>
                    </div>

                </div>
            </div>
            <div class="mt-8 text-center">
            </div>
            
        </section>
         </main>

         <!--mekanisme -->
         <main class="container mx-auto max-w-7xl px-4 py-8 md:py-12">
        <section id="pendaftaran" class="mt-16">
            <div class="text-center">
                <h2 class="mt-1 text-5xl font-bold text-primary dark:text-dark-primary">MEKANISME PENDAFTARAN</h2> <br>
                <p class="font-medium uppercase tracking-wider text-neutral dark:text-neutral-dark">MUSH’AB BIN ‘UMAIR QUR’ANIC ISLAMIC SCHOOL</p>
            </div>
            
            <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-3">
                <!-- Step 1 -->
                <div class="flex flex-col md:flex-row items-center gap-6 md:gap-8">
                    
                  <div class="card flex-1">
                      <div class="card-body md:flex items-center justify-between gap-6">
                          <div class="flex items-start gap-2">
                              <div class="w-20 aspect-square shrink-0 flex items-center justify-center rounded-lg bg-primary/10 text-primary text-4xl font-bold leading-none">
                                1
                              </div>
                              <div>
                                  <h4 class="card-title text-2xl">PEMBAYARAN BIAYA FORMULIR</h4>
                                  <p>
                                      Pembayaran Cash Bisa dilakukan di tempat kami pada jam kerja
                                      jam 07:30 - 16:00 WIB (Senin - Jum'at) ♦ lokasi SMP - SMA MBU
                                  </p>
                                  <br>
                                  <p class="text-neutral dark:text-neutral-dark">
                                      Membayar biaya formulir pendaftaran sebesar
                                      <strong class="text-primary dark:text-dark-primary">Rp 150.000,-</strong> ke rekening:
                                      <br>
                                      <strong class="text-secondary dark:text-primary-light">
                                          Bank Syariah Indonesia (BSI) 714-7844-152 Abdullah Nani,
                                          Kode Bank: 451
                                      </strong>
                                  </p>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
                <!-- Step 2 -->
                <div class="flex flex-col md:flex-row items-center gap-6 md:gap-8">
                    
                    <div class="card flex-1">
                        <div class="card-body md:flex items-center justify-between gap-6">
                          <div class="flex items-start gap-2">
                          <div class="w-20 aspect-square shrink-0 flex items-center justify-center rounded-lg bg-primary/10 text-primary text-4xl font-bold leading-none">
                            2
                          </div>
                          
                            <div>
                                <h4 class="card-title text-2xl">KONFIRMASI</h4>
                                <p>KONFIRMASI PEMBAYARAN BIAYA PPDB VIA TRANSFER</p><br>
                                <p class="text-neutral dark:text-neutral-dark">
                                    *SETELAH TRANSFER HARAP KONFIRMASI KE NOMOR <strong class="text-danger">(+62 812-8819-4240)</strong> <br> * Simpan Bukti Pembayaran untuk nantinya di upload ke link PPDB ,dikarenakan syarat meng-akses link PPDB adalah melunasi/memliki bukti pembayaran pelunasan biaya PPDB.
                                    <br>
                                    *Lalu mengisi form konfirmasi di website SPMB
                                </p>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex flex-col md:flex-row items-center gap-6 md:gap-8">
                    
                    <div class="card flex-1">
                        <div class="card-body md:flex items-center justify-between gap-6">
                          <div class="flex items-start gap-2">
                          <div class="w-20 aspect-square shrink-0 flex items-center justify-center rounded-lg bg-primary/10 text-primary text-4xl font-bold leading-none">
                            3
                          </div>
                            <div>
                                <h4 class="card-title text-2xl">PEMBUATAN AKUN SPMB</h4>
                                <P>*membaca seluruh panduan pendafataran di websute SPMB <br> *KONFIRMASI PEMBAYARAN BIAYA PPDB VIA TRANSFER</P> 
                                <p class="text-neutral dark:text-neutral-dark">
                                    *SETELAH TRANSFER HARAP KONFIRMASI KE NOMOR  <strong class="text-danger">(+62 812-8819-4240)</strong> <br>
                                    * Simpan Bukti Pembayaran untuk nantinya di upload ke link PPDB ,dikarenakan syarat meng-akses link PPDB adalah melunasi/memliki bukti pembayaran pelunasan biaya PPDB <br>
                                    *  Lalu mengisi form konfirmasi di website SPMB
                                </p>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <!-- step 4  -->
                 <div class="flex flex-col md:flex-row items-center gap-6 md:gap-8">
                    
                    <div class="card flex-1">
                        <div class="card-body md:flex items-center justify-between gap-6">
                          <div class="flex items-start gap-2">
                          <div class="w-20 aspect-square shrink-0 flex items-center justify-center rounded-lg bg-primary/10 text-primary text-4xl font-bold leading-none">
                            4
                          </div>
                            <div>
                                <h4 class="card-title text-2xl">MEMBACA PANDUAN PENDAFTARAN</h4>
                                <p>KONFIRMASI PEMBAYARAN BIAYA PPDB VIA TRANSFER</p><br>
                                <p class="text-neutral dark:text-neutral-dark">
                                    *SETELAH TRANSFER HARAP KONFIRMASI KE NOMOR <strong class="text-danger">(+62 812-8819-4240)</strong> <br> * Simpan Bukti Pembayaran untuk nantinya di upload ke link PPDB ,dikarenakan syarat meng-akses link PPDB adalah melunasi/memliki bukti pembayaran pelunasan biaya PPDB.
                                    <br>
                                    *Lalu mengisi form konfirmasi di website SPMB
                                </p>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <!-- step 5 -->
                 <div class="flex flex-col md:flex-row items-center gap-6 md:gap-8">
                    <div class="card flex-1">
                        <div class="card-body md:flex items-center justify-between gap-6">
                          <div class="flex items-start gap-2">
                          <div class="w-20 aspect-square shrink-0 flex items-center justify-center rounded-lg bg-primary/10 text-primary text-4xl font-bold leading-none">
                            5
                          </div>
                            <div>
                                <h4 class="card-title text-2xl">MENDOWNLOAD FILE PENDAFTARAN</h4>
                                <p>membaca seluruh panduan pendafataran di websute SPMB KONFIRMASI PEMBAYARAN BIAYA PPDB VIA TRANSFER</p><br>
                                <p class="text-neutral dark:text-neutral-dark">
                                    *SETELAH TRANSFER HARAP KONFIRMASI KE NOMOR <strong class="text-danger">(+62 812-8819-4240)</strong> <br> * Simpan Bukti Pembayaran untuk nantinya di upload ke link PPDB ,dikarenakan syarat meng-akses link PPDB adalah melunasi/memliki bukti pembayaran pelunasan biaya PPDB.
                                    <br>
                                    *Lalu mengisi form konfirmasi di website SPMB
                                </p>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <!-- Step 6 -->
                <div class="flex flex-col md:flex-row items-center gap-6 md:gap-8">
                    
                    <div class="card flex-1">
                        <div class="card-body md:flex items-center justify-between gap-6">
                          <div class="flex items-start gap-2">
                          <div class="w-20 aspect-square shrink-0 flex items-center justify-center rounded-lg bg-primary/10 text-primary text-4xl font-bold leading-none">
                            6
                          </div>
                            <div>
                                <h4 class="card-title text-2xl">MENGISI FOLMULIR PENDAFTARAN</h4>
                                <P>KONFIRMASI PEMBAYARAN BIAYA PPDB VIA TRANSFER</P> <br>
                                <p class="text-neutral dark:text-neutral-dark">
                                    *SETELAH TRANSFER HARAP KONFIRMASI KE NOMOR <strong class="text-danger">(+62 812-8819-4240)</strong> <br> * Simpan Bukti Pembayaran untuk nantinya di upload ke link PPDB ,dikarenakan syarat meng-akses link PPDB adalah melunasi/memliki bukti pembayaran pelunasan biaya PPDB.
                                    <br>
                                    *Lalu mengisi form konfirmasi di website SPMB
                                </p>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
         </main>
    <!-- ===== FOOTER ===== -->
    <footer class="mt-16 bg-secondary text-white dark:bg-secondary/90">
        <div class="container mx-auto max-w-7xl px-4 py-12 text-center">
            <a href="#" class="flex justify-center items-center gap-3">
                <img src="https://placehold.co/40x40/FFFFFF/0F4A1E?text=MBU" alt="Logo MBU" class="h-12 w-12 rounded-full border-2 border-accent">
                <div class="flex flex-col text-left">
                    <span class="text-sm font-medium uppercase tracking-wider text-accent">MUSH'AB BIN UMAIR</span>
                    <span class="text-base font-semibold text-white">ISLAMIC SCHOOL</span>
                </div>
            </a>
            <p class="mt-4 text-sm text-white/70">
                Jl. Pendidikan No. 1, Kota Harapan, 17123
                <br>
                Email:mushabbinumairqsbs@gmail.com | Telp: (+62 812-8819-4240)
            </p>
            <p class="mt-8 border-t border-white/20 pt-6 text-xs text-white/50">
                &copy; 2024 Mush'ab Bin Umair Islamic School. All rights reserved.
            </p>
        </div>
    </footer>

    <a href="https://wa.me/<?php echo e(env('WHATSAPP_NUMBER')); ?>?text=<?php echo e(urlencode(env('WHATSAPP_MESSAGE'))); ?>" 
           target="_blank"
           class="fixed bottom-6 right-6 bg-green-500 text-white p-4 rounded-full shadow-lg hover:bg-green-600 transition-colors">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </a>
    <!-- Muat Alpine.js dari CDN -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js" defer></script>
</body>
</html>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/welcome.blade.php ENDPATH**/ ?>