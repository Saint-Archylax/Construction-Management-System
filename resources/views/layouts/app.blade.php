<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <title>@yield('title', 'Inventory Management') - Metalift Construction</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/8230e8fec1.js" crossorigin="anonymous"></script>
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    
    @stack('styles')
</head>
<body>
    
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <img src="{{ asset('images/metalift-logo.png') }}" alt="Logo" class="logo-img">
            </div>  
            <button class="toggle-btn" onclick="toggleSidebar()">
                <span id="toggleIcon"><i class="fa-solid fa-chevron-left fa-sm" style="color: #ffffff;"></i></span>
            </button>
        </div>
        
        <div class="sidebar-menu">
            <a href="#" class="menu-item">
                <div class="menu-icon"></div>
                <span class="menu-text">
                    <div class="container-icon">
                        <div><i class="fa-brands fa-r-project fa-lg" style="color: #ffffff;"></i></div>
                        <div>Project</div>
                    </div>
                </span>
            </a>
            <a href="#" class="menu-item">
                <div class="menu-icon"></div>
                <span class="menu-text">
                    <div class="container-icon">
                        <div><i class="fa-solid fa-people-group fa-lg" style="color: #ffffff;"></i></div>
                        <div>Team</div>
                    </div>
                </span>
            </a>
            <a href="#" class="menu-item">
                <div class="menu-icon"></div>
                <span class="menu-text">
                    <div class="container-icon">
                        <div><i class="fa-solid fa-chart-line fa-lg" style="color: #ffffff;"></i></div>
                        <div>Finance</div>
                    </div>
                </span>
            </a>
            <a href="{{ route('inventory.index') }}" class="menu-item active">
                <div class="menu-icon"></div>
                <span class="menu-text">
                    <div class="container-icon">
                        <div><i class="fa-solid fa-cart-flatbed fa-lg" style="color: #ffffff;"></i></div>
                        <div>Inventory</div>
                    </div>
                </span>
            </a>
            <a href="#" class="menu-item">
                <div class="menu-icon"></div>
                <span class="menu-text">
                    <div class="container-icon">
                        <div><i class="fa-solid fa-box-open fa-lg" style="color: #ffffff;"></i></div>
                        <div>Materials</div>
                    </div>
                </span>
            </a>
        </div>
        
        <div class="logout-section">
            <a href="#" class="menu-item">
                <div class="menu-icon"></div>
                <span class="menu-text">Account</span>
            </a>
            <a href="#" class="menu-item">
                <div class="menu-icon"></div>
                <span class="menu-text">Report a Problem</span>
            </a>
            <div class="logout">
                <a href="#" class="menu-item">
                    <div class="menu-icon"></div>
                    <span class="menu-text">Logout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const icon = document.getElementById('toggleIcon');
            sidebar.classList.toggle('collapsed');
            icon.textContent = sidebar.classList.contains('collapsed') ? '☰' : '✕';
        }
    </script>
    @stack('scripts')
</body>
</html>