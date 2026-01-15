<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'PPDB Sekolah') }}</title>
    
    <!-- Mazer CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/css/app.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/css/iconly.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Fix notification dropdown position */
        .notification-dropdown {
            position: absolute !important;
            right: 0 !important;
            left: auto !important;
            margin-top: 0.5rem !important;
        }
        
        .notification-dropdown .dropdown-item {
            white-space: normal;
            padding: 0.5rem 1rem;
        }
        
        .notification-dropdown .dropdown-item:hover {
            background-color: #f8f9fa;
        }
    </style>
    
    @livewireStyles
    @stack('styles')
</head>
<body>
    <div id="app">
        <!-- Sidebar -->
        @include('layouts.partials.mazer-sidebar-user')
        
        <div id="main">
            <!-- Header -->
            @include('layouts.partials.mazer-header-user')
            
            <!-- Main Content -->
            <div class="page-content">
                @yield('content')
            </div>
            
            <!-- Footer -->
            @include('layouts.partials.mazer-footer')
        </div>
    </div>
    
    @livewireScripts
    
    <!-- Mazer Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/static/js/components/dark.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/js/app.js"></script>
    
    <script>
        // Ensure dropdowns work after page load
        document.addEventListener('DOMContentLoaded', function() {
            // Force re-initialize dropdowns
            const dropdowns = document.querySelectorAll('[data-bs-toggle="dropdown"]');
            dropdowns.forEach(function(dropdown) {
                new bootstrap.Dropdown(dropdown, {
                    boundary: 'viewport'
                });
            });
            
            // Manual click handler as backup
            document.getElementById('notifDropdown')?.addEventListener('click', function(e) {
                e.preventDefault();
                const dropdownMenu = this.nextElementSibling;
                if (dropdownMenu.classList.contains('show')) {
                    dropdownMenu.classList.remove('show');
                } else {
                    // Close other dropdowns first
                    document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                        menu.classList.remove('show');
                    });
                    dropdownMenu.classList.add('show');
                }
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                        menu.classList.remove('show');
                    });
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
