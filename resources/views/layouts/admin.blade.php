<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Toko Elektronik')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Nunito', sans-serif;
        }

        body {
            background-color: #f8f9fc;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            width: 250px;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: all 0.3s;
        }

        .sidebar .sidebar-brand {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: 0.05rem;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar .sidebar-brand .sidebar-brand-icon {
            margin-right: 8px;
        }

        .sidebar .nav-item {
            position: relative;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 0.9rem;
            width: 20px;
            text-align: center;
        }

        .sidebar hr.sidebar-divider {
            border-top: 1px solid rgba(255,255,255,0.15);
            margin: 0 1rem;
        }

        .sidebar .sidebar-heading {
            padding: 12px 20px 5px;
            font-size: 0.65rem;
            font-weight: 800;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            letter-spacing: 0.13rem;
        }

        /* Content */
        #content-wrapper {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        #content {
            flex: 1;
        }

        /* Topbar */
        .topbar {
            height: 70px;
            background-color: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.15);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }

        .topbar .topbar-search {
            max-width: 400px;
        }

        .topbar .nav-item .nav-link {
            color: #858796;
            padding: 0 12px;
            position: relative;
        }

        .topbar .badge-counter {
            position: absolute;
            top: -4px;
            right: 2px;
            font-size: 0.6rem;
        }

        .topbar .img-profile {
            width: 36px;
            height: 36px;
            object-fit: cover;
        }

        /* Cards */
        .card-stats {
            border-left: 4px solid;
            border-radius: 0.35rem;
        }

        .card-stats.border-primary { border-left-color: #4e73df; }
        .card-stats.border-success { border-left-color: #1cc88a; }
        .card-stats.border-info    { border-left-color: #36b9cc; }
        .card-stats.border-warning { border-left-color: #f6c23e; }

        /* Footer */
        footer.sticky-footer {
            padding: 2rem 0;
            background-color: #fff;
            box-shadow: 0 -0.15rem 1.75rem 0 rgba(58,59,69,0.05);
        }

        /* Table */
        .table th {
            background-color: #f8f9fc;
            font-weight: 700;
            font-size: 0.85rem;
            color: #5a5c69;
        }

        .product-thumb {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            .sidebar.show {
                width: 250px;
            }
            #content-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <a class="sidebar-brand" href="{{ route('dashboard') }}">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SB ADMIN <sup>2</sup></div>
            </a>

            <hr class="sidebar-divider my-0">

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <hr class="sidebar-divider">

                <div class="sidebar-heading">Menu</div>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <i class="fas fa-fw fa-box"></i>
                        <span>Product</span>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- End Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper">
            <!-- Topbar -->
            <nav class="topbar">
                <div class="d-flex align-items-center">
                    <button class="btn btn-link d-md-none" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <form class="topbar-search d-none d-md-flex" action="{{ route('products.index') }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Search for..." value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <ul class="nav align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-envelope fa-fw"></i>
                            <span class="badge bg-danger badge-counter">3</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-bell fa-fw"></i>
                            <span class="badge bg-warning badge-counter">7</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="me-2 d-none d-lg-inline text-gray-600 small fw-bold">
                                {{ Auth::check() ? Auth::user()->name : 'admin' }}
                            </span>
                            <img class="img-profile rounded-circle" src="https://ui-avatars.com/api/?name={{ Auth::check() ? urlencode(Auth::user()->name) : 'Admin' }}&background=4e73df&color=fff">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            @auth
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i> Logout</button>
                                </form>
                            </li>
                            @else
                            <li><a class="dropdown-item" href="{{ route('login') }}"><i class="fas fa-sign-in-alt fa-sm fa-fw me-2 text-gray-400"></i> Login</a></li>
                            @endauth
                        </ul>
                    </li>
                </ul>
            </nav>
            <!-- End Topbar -->

            <!-- Main Content -->
            <div id="content" class="p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
            <!-- End Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer">
                <div class="container">
                    <div class="text-center">
                        <span class="text-muted">Copyright &copy; Toko Elektronik {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>
        </div>
        <!-- End Content Wrapper -->
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>
