<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PCLUXE Admin! </title>

   <!-- Classic favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/front/favicon/favicon.ico') }}" type="image/x-icon">
    <!-- PNG favicons -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/front/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/front/favicon/favicon-16x16.png') }}">
    <!-- Apple Touch Icons -->
    <link rel="apple-touch-icon"  href="{{ asset('assets/front/favicon/apple-touch-icon.png') }}">

    <!-- Android -->
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/front/favicon/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('assets/front/favicon/android-chrome-512x512.png') }}">

    <!-- Manifest for PWA -->
    <link rel="manifest" href="{{ asset('assets/front/favicon/site.webmanifest') }}">

    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&amp;display=swap" rel="stylesheet">

    <!-- Custom Admin Styles -->
    <!-- Corrected asset paths using asset() helper -->
    <link rel="stylesheet" href="{{ asset('assets/back/dist/icons/bootstrap-icons-1.4.0/bootstrap-icons.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/back/dist/css/bootstrap-docs.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/back/libs/slick/slick.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/back/dist/css/app.min.css') }}" type="text/css">
     <link rel="stylesheet" href="{{ asset('assets/front/css/preloader.css') }}">

    <!-- SweetAlert2 CDN -->
    <script src="[https://cdn.jsdelivr.net/npm/sweetalert2@11](https://cdn.jsdelivr.net/npm/sweetalert2@11)"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

</head>

<body>

     <!-- prealoder area start -->
    <div id="loading">
        <div id="loading-center">
            <div id="loading-center-absolute">
                <div class="object" id="first_object"></div>
                <div class="object" id="second_object"></div>
                <div class="object" id="third_object"></div>
            </div>
        </div>
    </div>
    <!-- prealoder area end -->

    <!-- menu -->
    <div class="menu">
        <div class="menu-header">
            <a href="{{ route('admin.dashboard') }}" class="menu-header-logo">
                 <h2 style="font-family: Georgia, 'Times New Roman', Times, serif; ">PCLUXE</h2>
            </a>
            <a href="" class="btn btn-sm menu-close-btn">
                <i class="bi bi-x"></i>
            </a>
        </div>
        <div class="menu-body">
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center" data-bs-toggle="dropdown">
                    <div class="avatar me-3">
                        
                        
                    </div>
                    <div>
                        <div class="fw-bold">PCLUXE ADMIN</div>
                        <small class="text-muted">Profile</small>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    
                    <a href="{{ route('admin.settings') }}" class="dropdown-item d-flex align-items-center" >
                        <i class="bi bi-gear dropdown-item-icon"></i> Settings
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
                            <i class="bi bi-box-arrow-right dropdown-item-icon"></i> Logout
                        </button>
                    </form>

                </div>
            </div>
            <ul>
                <li class="menu-divider">E-Commerce</li>
               
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <span class="nav-link-icon">
                            <i class="bi bi-globe2"></i>
                        </span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.orders.*') ? 'active' : '' }}" href="#ordersSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="{{ Request::routeIs('admin.orders.*') ? 'true' : 'false' }}" aria-controls="ordersSubmenu">
                        <span class="nav-link-icon">
                            <i class="bi bi-receipt"></i>
                        </span>
                        <span>Orders</span>
                    </a>
                    <ul class="collapse {{ Request::routeIs('admin.orders.*') ? 'show' : '' }}" id="ordersSubmenu">
                        <li>
                            <a class="nav-link {{ Request::routeIs('admin.orders.index') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">View All Orders</a>
                        </li>
                        {{-- Add other order-related links here if needed, e.g., "Pending Orders" --}}
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
                        <span class="nav-link-icon">
                            <i class="bi bi-person"></i>
                        </span>
                        <span>Admin Settings</span>
                    </a>
                </li>
                 <li>
                    <a href="#">
                        <span class="nav-link-icon">
                            <i class="bi bi-truck"></i>
                        </span>
                        <span>Products</span>
                    </a>
                    <ul>
                        <li>
                            <a href="{{ route('admin.products.create') }}">Add Product</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.products.index') }}">Product List</a>
                        </li>
                    </ul>
                </li>

                
               
                <li>
                    <a href="{{ route('admin.settings') }}">
                        <span class="nav-link-icon">
                            <i class="bi bi-gear"></i>
                        </span>
                        <span>Settings</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
    <!-- ./  menu -->

    <!-- layout-wrapper -->
    <div class="layout-wrapper">

        <!-- header -->
        <div class="header">
            <div class="menu-toggle-btn"> <!-- Menu close button for mobile devices -->
                <a href="#">
                    <i class="bi bi-list"></i>
                </a>
            </div>
            <!-- Logo -->
            <a href="{{ route('admin.dashboard') }}" class="logo">
                 <h2 style="font-family: Georgia, 'Times New Roman', Times, serif; ">PCLUXE</h2>
            </a>
            <!-- ./ Logo -->
            <div class="page-title">Overview</div>
            <form class="search-form">
                <div class="input-group">
                    <button class="btn btn-outline-light" type="button" id="button-addon1">
                        <i class="bi bi-search"></i>
                    </button>
                    <input type="text" class="form-control" placeholder="Search..."
                        aria-label="Example text with button addon" aria-describedby="button-addon1">
                    <a href="#" class="btn btn-outline-light close-header-search-bar">
                        <i class="bi bi-x"></i>
                    </a>
                </div>
            </form>
            <div class="header-bar ms-auto">
                <ul class="navbar-nav justify-content-end">


                    <li class="nav-item ms-3">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-icon">
                            <i class="bi bi-plus-circle"></i> Add Product
                        </a>
                    </li>
                </ul>
            </div>
            <!-- Header mobile buttons -->
            <div class="header-mobile-buttons">
                <a href="#" class="search-bar-btn">
                    <i class="bi bi-search"></i>
                </a>
                <a href="#" class="actions-btn">
                    <i class="bi bi-three-dots"></i>
                </a>
            </div>
            <!-- ./ Header mobile buttons -->
        </div>
        <!-- ./ header -->

        <div class="content">
            @yield('content')
        </div>


        <!-- content-footer -->
        <footer class="content-footer">
            <div>© 2025 PCLUXE- <a href="#" target="_blank">PCLUXE</a></div>
            
        </footer>
        <!-- ./ content-footer -->

    </div>
    <!-- ./ layout-wrapper -->

    <!-- Bundle scripts -->
    <script src="{{ asset('assets/back/libs/bundle.js') }}"></script>

    <!-- Apex chart -->
    <script src="{{ asset('assets/back/libs/charts/apex/apexcharts.min.js') }}"></script>

    <!-- Slick -->
    <script src="{{ asset('assets/back/libs/slick/slick.min.js') }}"></script>

    <!-- Examples -->
    <script src="{{ asset('assets/back/dist/js/examples/dashboard.js') }}"></script>

    <!-- Main Javascript file -->
    <script src="{{ asset('assets/back/dist/js/app.min.js') }}"></script>
    
 
    <script src="{{ asset('assets/front/js/main.js') }}"></script>
</body>


</html>