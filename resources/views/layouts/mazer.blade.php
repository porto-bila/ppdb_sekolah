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
    
    <!-- Font Awesome for additional icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Livewire Styles -->
    @livewireStyles
    
    <!-- Custom styles for dropdown -->
    <style>
        [data-bs-toggle="dropdown"] {
            cursor: pointer;
            user-select: none;
        }
        .dropdown-menu {
            z-index: 1050 !important;
        }
        .user-menu {
            cursor: pointer;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div id="app">
        <!-- Sidebar -->
        @include('layouts.partials.mazer-sidebar')
        
        <div id="main">
            <!-- Header -->
            @include('layouts.partials.mazer-header')
            
            <!-- Main Content -->
            <div class="page-content">
                @yield('content')
            </div>
            
            <!-- Footer -->
            @include('layouts.partials.mazer-footer')
        </div>
    </div>
    
    <!-- Livewire Scripts - Load FIRST before other scripts -->
    @livewireScripts
    
    <!-- Mazer Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/static/js/components/dark.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/js/app.js"></script>
    
    <!-- Initialize Dropdowns - Must run after all scripts loaded -->
    <script>
        // Wait for all scripts to load
        window.addEventListener('load', function() {
            // Force initialize all dropdowns
            var dropdownElementList = document.querySelectorAll('[data-bs-toggle="dropdown"]');
            dropdownElementList.forEach(function(dropdownToggleEl) {
                // Remove any existing dropdown instance
                var existingDropdown = bootstrap.Dropdown.getInstance(dropdownToggleEl);
                if (existingDropdown) {
                    existingDropdown.dispose();
                }
                // Create new dropdown instance
                new bootstrap.Dropdown(dropdownToggleEl, {
                    autoClose: true,
                    boundary: 'viewport'
                });
            });
            
            // Also add click event listeners as fallback
            document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(function(element) {
                element.addEventListener('click', function(e) {
                    e.preventDefault();
                    var dropdown = bootstrap.Dropdown.getOrCreateInstance(this);
                    dropdown.toggle();
                });
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
