<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Laundry Management System">
    <meta name="author" content="">

    <title>{{ config('app.name', 'Kucira') }} - @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Custom fonts for this template-->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    @stack('css')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
                <div class="sidebar-brand-icon">
                    <img src="{{ asset('assets/img/app-icon.jpg') }}" alt="Logo" class="rounded shadow-sm" style="width: 38px; height: 38px; object-fit: cover;">
                </div>
                <div class="sidebar-brand-text mx-3">Kucira</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                @if(auth()->user()->isSuperAdmin())
                <a class="nav-link" href="{{ route('superadmin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>SaaS Overview</span></a>
                @else
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
                @endif
            </li>

            @if(auth()->user()->isSuperAdmin())
            <!-- Divider -->
            <hr class="sidebar-divider">
            <div class="sidebar-heading">SaaS Management</div>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('superadmin.tenants') }}">
                    <i class="fas fa-fw fa-store-alt"></i>
                    <span>Kelola Tenant</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('superadmin.invoices') }}">
                    <i class="fas fa-fw fa-file-invoice-dollar"></i>
                    <span>Invoice Langganan</span></a>
            </li>
            @endif

            @if(!auth()->user()->isSuperAdmin())
            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">Operasional Kasir</div>

            <!-- Nav Item - POS -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('pos.index') }}">
                    <i class="fas fa-fw fa-cash-register"></i>
                    <span>Mesin Kasir (POS)</span></a>
            </li>

            <!-- Nav Item - Shift -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('shifts.index') }}">
                    <i class="fas fa-fw fa-clock"></i>
                    <span>Shift Kasir</span></a>
            </li>

            <!-- Nav Item - Transaksi -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('transactions.index') }}">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Data Transaksi</span></a>
            </li>

            @if(auth()->user()->isOwner())
            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Master Data
            </div>

            <!-- Nav Item - Master Data Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMaster"
                    aria-expanded="true" aria-controls="collapseMaster">
                    <i class="fas fa-fw fa-database"></i>
                    <span>Basis Data Laundry</span>
                </a>
                <div id="collapseMaster" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('services.index') }}">Layanan Laundry</a>
                        <a class="collapse-item" href="{{ route('customers.index') }}">Data Pelanggan</a>
                        <a class="collapse-item" href="{{ route('users.index') }}">Manajemen User</a>
                    </div>
                </div>
            </li>

            <!-- Heading -->
            <div class="sidebar-heading">
                Keuangan & Stok
            </div>

            <!-- Nav Item - Inventori & Pengeluaran -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFinance"
                    aria-expanded="true" aria-controls="collapseFinance">
                    <i class="fas fa-fw fa-wallet"></i>
                    <span>Kontrol Internal</span>
                </a>
                <div id="collapseFinance" class="collapse" aria-labelledby="headingFinance" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('expenses.index') }}">Pengeluaran Toko</a>
                        <a class="collapse-item" href="{{ route('inventories.index') }}">Inventori (Stok)</a>
                    </div>
                </div>
            </li>

            <!-- Heading -->
            <div class="sidebar-heading">Laporan & Pengaturan</div>

            <!-- Nav Item - Laporan -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('reports.index') }}">
                    <i class="fas fa-fw fa-file-invoice"></i>
                    <span>Laporan Laba Rugi</span></a>
            </li>

            <!-- Nav Item - Pengaturan -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('settings.index') }}">
                    <i class="fas fa-fw fa-cogs"></i>
                    <span>Pengaturan Struk & Sistem</span></a>
            </li>

            <!-- Nav Item - Subscription -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('subscription.index') }}">
                    <i class="fas fa-fw fa-crown text-warning"></i>
                    <span>Paket Langganan</span>
                    @if(isset($currentTenant))
                    <span class="badge badge-{{ $currentTenant->status === 'active' ? 'success' : 'warning' }} float-right mt-1">
                        {{ strtoupper($currentTenant->status) }}
                    </span>
                    @endif
                </a>
            </li>
            @endif
            @endif

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Link Eksternal
            </div>

            <!-- Nav Item - Public View -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('status-checker.index') }}" target="_blank">
                    <i class="fas fa-fw fa-external-link-alt"></i>
                    <span>Halaman Cek Status</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Left info: Tenant name & trial warning -->
                    @if(isset($currentTenant))
                    <div class="d-none d-md-flex align-items-center ml-2">
                        <span class="font-weight-bold text-dark mr-2"><i class="fas fa-store text-primary mr-1"></i> {{ $currentTenant->name }}</span>
                        @if($currentTenant->status === 'trial')
                        <span class="badge badge-warning font-weight-bold py-1 px-2">
                            <i class="fas fa-clock mr-1"></i> Trial: {{ $currentTenant->getRemainingDays() }} hari lagi
                        </span>
                        @else
                        <span class="badge badge-success font-weight-bold py-1 px-2">
                            <i class="fas fa-check mr-1"></i> {{ $currentPlan->name ?? 'Active' }}
                        </span>
                        @endif
                    </div>
                    @elseif(auth()->user()->isSuperAdmin())
                    <div class="d-none d-md-flex align-items-center ml-2">
                        <span class="badge badge-danger font-weight-bold py-1 px-2">
                            <i class="fas fa-shield-alt mr-1"></i> SuperAdmin Platform Mode
                        </span>
                    </div>
                    @endif

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        @if(session('impersonator_id'))
                        <li class="nav-item d-flex align-items-center mr-3">
                            <form action="{{ route('superadmin.stop-impersonate') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-sm font-weight-bold shadow-sm">
                                    <i class="fas fa-sign-out-alt mr-1"></i> Kembali ke SuperAdmin
                                </button>
                            </form>
                        </li>
                        @endif

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="d-flex flex-column text-right mr-2">
                                    <span class="d-none d-lg-inline text-gray-800 small font-weight-bold">{{ auth()->user()->name }}</span>
                                    <span class="d-none d-lg-inline text-gray-500 x-small">{{ ucfirst(auth()->user()->role) }}</span>
                                </div>
                                <div class="bg-primary rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-user-circle text-white"></i>
                                </div>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile.index') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                @if(auth()->user()->isOwner())
                                <a class="dropdown-item" href="{{ route('subscription.index') }}">
                                    <i class="fas fa-crown fa-sm fa-fw mr-2 text-warning"></i>
                                    Langganan SaaS
                                </a>
                                @endif
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Impersonation Alert Banner -->
                @if(session('impersonator_id'))
                <div class="container-fluid mb-3">
                    <div class="alert alert-warning border-0 shadow-sm d-flex justify-content-between align-items-center mb-0">
                        <div>
                            <i class="fas fa-user-secret fa-lg mr-2"></i>
                            <strong>Mode Impersonasi Aktif:</strong> Anda sedang melihat & mengoperasikan sistem atas nama <strong>{{ $currentTenant->name ?? 'Tenant' }}</strong>.
                        </div>
                        <form action="{{ route('superadmin.stop-impersonate') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-dark btn-sm font-weight-bold">
                                Selesai & Kembali ke SuperAdmin
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm border-left-success">
                        {{ session('success') }}
                    </div>
                    @endif
                    
                    @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm border-left-danger">
                        {{ session('error') }}
                    </div>
                    @endif

                    @yield('content')
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Kucira {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Custom Logout Modal (Optional, skipped for simplicity) -->

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
    @stack('js')
</body>
</html>
