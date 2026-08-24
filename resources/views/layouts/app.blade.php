<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SOP Gudang') - Metinca</title>

    <link rel="shortcut icon" href="{{ asset('assets/compiled/svg/favicon.svg') }}" type="image/x-icon">
    <link class="main-stylesheet" rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/iconly.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Flatpickr CSS untuk Kalender -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css" id="flatpickr-dark-theme" disabled>

    <style>
        /* Supaya section tidak ketutup navbar fixed saat di-scroll via anchor menu */
        [id] { scroll-margin-top: 100px; }
        .notification-badge { position: absolute; top: -5px; right: -5px; font-size: 0.6rem; padding: 0.25em 0.4em; }
    </style>

    @stack('styles')
</head>

<body>
    <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>
    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <a href="{{ route('dashboard') ?? '#' }}" class="d-flex align-items-center gap-3" style="text-decoration: none;">
                                <img src="{{ asset('assets/images/logo/logo-metinca.jpg') }}" alt="Logo Metinca" style="height: 45px; width: auto; object-fit: contain;">
                                <div class="d-flex flex-column text-start">
                                    <span class="font-extrabold" style="font-size: 1.1rem; line-height: 1.2; color: #435ebe;">METINCA PRIMA</span>
                                    <span class="font-semibold text-muted" style="font-size: 0.7rem; letter-spacing: 0.5px;">INDUSTRIAL WORKS</span>
                                </div>
                            </a>
                        </div>
                        <div class="theme-toggle d-flex gap-2 align-items-center mt-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 21 21"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2" opacity=".3"></path><g transform="translate(-210 -1)"><path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path><circle cx="220.5" cy="11.5" r="4"></circle><path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path></g></g></svg>
                            <div class="form-check form-switch fs-6">
                                <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor: pointer">
                                <label class="form-check-label"></label>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path fill="currentColor" d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z"></path></svg>
                        </div>
                        <div class="sidebar-toggler x"><a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a></div>
                    </div>
                </div>

                <!-- SIDEBAR MENU LENGKAP -->
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu Utama Gudang</li>

                        <!-- Menu Supervisor -->
                        @if(Auth::check() && Auth::user()->role === 'supervisor')
                            <li class="sidebar-item {{ request()->routeIs('supervisor.index') ? 'active' : '' }}">
                                <a href="{{ route('supervisor.index') }}" class="sidebar-link"><i class="bi bi-grid-fill"></i><span>Dashboard SPV</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('supervisor.approval_masuk') ? 'active' : '' }}">
                                <a href="{{ route('supervisor.approval_masuk') }}" class="sidebar-link"><i class="bi bi-box-arrow-in-right"></i><span>Approval Masuk</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('supervisor.approval_keluar') ? 'active' : '' }}">
                                <a href="{{ route('supervisor.approval_keluar') }}" class="sidebar-link"><i class="bi bi-box-arrow-right"></i><span>Approval Keluar</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('supervisor.master_rak') ? 'active' : '' }}">
                                <a href="{{ route('supervisor.master_rak') }}" class="sidebar-link"><i class="bi bi-grid-1x2-fill"></i><span>Master Lokasi Rak</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('supervisor.monitoring_stok') ? 'active' : '' }}">
                                <a href="{{ route('supervisor.monitoring_stok') }}" class="sidebar-link"><i class="bi bi-box-seam-fill"></i><span>Monitoring Stok</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('supervisor.log_aktivitas') ? 'active' : '' }}">
                                <a href="{{ route('supervisor.log_aktivitas') }}" class="sidebar-link"><i class="bi bi-clock-history"></i><span>Log Aktivitas</span></a>
                            </li>
                            <!-- <li class="sidebar-item {{ request()->is('supervisor/cetak-stok-pdf') ? 'active' : '' }}">
                                <a href="{{ route('supervisor.cetak_pdf') }}" target="_blank" class="sidebar-link"><i class="bi bi-file-earmark-spreadsheet-fill"></i><span>Laporan Gudang</span></a>
                            </li> -->
                        @endif

                        <!-- Menu Foreman -->
                        @if(Auth::check() && Auth::user()->role === 'foreman')
                            <li class="sidebar-item {{ request()->routeIs('foreman.dashboard') ? 'active' : '' }}">
                                <a href="{{ route('foreman.dashboard') }}" class="sidebar-link"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('foreman.input_barang') ? 'active' : '' }}">
                                <a href="{{ route('foreman.input_barang') }}" class='sidebar-link'><i class="bi bi-box-arrow-in-down"></i><span>Input Barang Masuk</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('foreman.penentuan_lokasi') ? 'active' : '' }}">
                                <a href="{{ route('foreman.penentuan_lokasi') }}" class='sidebar-link'><i class="bi bi-geo-alt"></i><span>Penentuan Lokasi Rak</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('foreman.request_keluar') ? 'active' : '' }}">
                                <a href="{{ route('foreman.request_keluar') }}" class='sidebar-link'><i class="bi bi-box-arrow-up"></i><span>Request Barang Keluar</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('foreman.master_barang') ? 'active' : '' }}">
                                <a href="{{ route('foreman.master_barang') }}" class='sidebar-link'><i class="bi bi-box-seam"></i><span>Data Barang</span></a>
                            </li>
                            <!-- <li class="sidebar-item {{ request()->routeIs('foreman.riwayat') ? 'active' : '' }}">
                                <a href="{{ route('foreman.riwayat') }}" class='sidebar-link'><i class="bi bi-clock-history"></i><span>Riwayat Barang</span></a>
                            </li> -->
                        @endif

                        <!-- Menu Operator -->
                        @if(Auth::check() && Auth::user()->role === 'operator')
                            <li class="sidebar-item {{ request()->routeIs('operator.dashboard') ? 'active' : '' }}">
                                <a href="{{ route('operator.dashboard') }}" class="sidebar-link"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('operator.tugas_penempatan') ? 'active' : '' }}">
                                <a href="{{ route('operator.tugas_penempatan') }}" class="sidebar-link"><i class="bi bi-geo-alt-fill"></i><span>Tugas Penempatan</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('operator.tugas_pengeluaran') ? 'active' : '' }}">
                                <a href="{{ route('operator.tugas_pengeluaran') }}" class="sidebar-link"><i class="bi bi-truck"></i><span>Tugas Pengeluaran</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('operator.riwayat_tugas') ? 'active' : '' }}">
                                <a href="{{ route('operator.riwayat_tugas') }}" class="sidebar-link"><i class="bi bi-check2-all"></i><span>Riwayat Tugas</span></a>
                            </li>
                        @endif

                        <!-- Menu Manager -->
                        @if(Auth::check() && Auth::user()->role === 'manager_ppc')
                            <li class="sidebar-item {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
                                <a href="{{ route('manager.dashboard') }}" class="sidebar-link"><i class="bi bi-grid-fill"></i><span>Dashboard Eksekutif</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('manager.laporan_masuk') ? 'active' : '' }}">
                                <a href="{{ route('manager.laporan_masuk') }}" class="sidebar-link"><i class="bi bi-graph-down-arrow text-success"></i><span>Laporan Barang Masuk</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('manager.laporan_keluar') ? 'active' : '' }}">
                                <a href="{{ route('manager.laporan_keluar') }}" class="sidebar-link"><i class="bi bi-graph-up-arrow text-danger"></i><span>Laporan Barang Keluar</span></a>
                            </li>
                            <li class="sidebar-item {{ request()->routeIs('manager.laporan_stok') ? 'active' : '' }}">
                                <a href="{{ route('manager.laporan_stok') }}" class="sidebar-link"><i class="bi bi-bar-chart-fill text-info"></i><span>Laporan Stok & Lokasi</span></a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <div id="main" class="layout-navbar navbar-fixed">
            <header>
                <nav class="navbar navbar-expand navbar-light navbar-top">
                    <div class="container-fluid">
                        <a href="#" class="burger-btn d-block"><i class="bi bi-justify fs-3"></i></a>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ms-auto mb-lg-0">
                                
                                <!-- NOTIFIKASI REAL-TIME -->
                                @php
                                    $notifications = [];
                                    $totalNotifCount = 0;
                                    
                                    if(Auth::check()) {
                                        $role = Auth::user()->role;
                                        
                                        if($role === 'supervisor') {
                                            $bmPending = \App\Models\BarangMasuk::where('status', 'pending')->count();
                                            if($bmPending > 0) {
                                                $notifications[] = [
                                                    'title' => 'Approval Masuk',
                                                    'message' => "$bmPending barang menunggu persetujuan masuk.",
                                                    'link' => route('supervisor.approval_masuk'),
                                                    'icon' => 'bi-box-arrow-in-right',
                                                    'color' => 'primary'
                                                ];
                                                $totalNotifCount += $bmPending;
                                            }
                                            
                                            $bkPending = \App\Models\BarangKeluar::where('status_proses', 'pending')->count();
                                            if($bkPending > 0) {
                                                $notifications[] = [
                                                    'title' => 'Approval Keluar',
                                                    'message' => "$bkPending request barang keluar menunggu persetujuan.",
                                                    'link' => route('supervisor.approval_keluar'),
                                                    'icon' => 'bi-box-arrow-right',
                                                    'color' => 'warning'
                                                ];
                                                $totalNotifCount += $bkPending;
                                            }

                                            // Notifikasi Pergerakan Barang: Foreman -> Operator (Masuk)
                                            $diprosesOp = \App\Models\BarangMasuk::where('status', 'diproses_operator')->count();
                                            if($diprosesOp > 0) {
                                                $notifications[] = [
                                                    'title' => 'Proses Penempatan',
                                                    'message' => "$diprosesOp barang sedang ditugaskan dan diproses oleh Operator.",
                                                    'link' => route('supervisor.log_aktivitas'),
                                                    'icon' => 'bi-arrow-repeat',
                                                    'color' => 'info'
                                                ];
                                                $totalNotifCount += $diprosesOp;
                                            }

                                            // Notifikasi Operator Selesai Menempatkan (Hari Ini)
                                            $selesaiMasuk = \App\Models\BarangMasuk::whereIn('status', ['terkonfirmasi', 'selesai'])->whereDate('updated_at', \Carbon\Carbon::today())->count();
                                            if($selesaiMasuk > 0) {
                                                $notifications[] = [
                                                    'title' => 'Penempatan Selesai',
                                                    'message' => "$selesaiMasuk barang telah selesai diletakkan di rak hari ini.",
                                                    'link' => route('supervisor.log_aktivitas'),
                                                    'icon' => 'bi-check-circle',
                                                    'color' => 'success'
                                                ];
                                                $totalNotifCount += $selesaiMasuk;
                                            }

                                            // Notifikasi Operator Selesai Mengeluarkan (Hari Ini)
                                            $selesaiKeluar = \App\Models\BarangKeluar::whereIn('status_proses', ['terkonfirmasi', 'selesai'])->whereDate('updated_at', \Carbon\Carbon::today())->count();
                                            if($selesaiKeluar > 0) {
                                                $notifications[] = [
                                                    'title' => 'Pengeluaran Selesai',
                                                    'message' => "$selesaiKeluar barang telah selesai dikeluarkan hari ini.",
                                                    'link' => route('supervisor.log_aktivitas'),
                                                    'icon' => 'bi-box-seam',
                                                    'color' => 'success'
                                                ];
                                                $totalNotifCount += $selesaiKeluar;
                                            }
                                        }
                                        elseif($role === 'foreman') {
                                            $bmPlot = \App\Models\BarangMasuk::where('status', 'approved')->where(function($q){ $q->whereNull('zonasi_rak')->orWhere('zonasi_rak', ''); })->count();
                                            if($bmPlot > 0) {
                                                $notifications[] = [
                                                    'title' => 'Plotting Rak',
                                                    'message' => "$bmPlot barang perlu penentuan lokasi rak.",
                                                    'link' => route('foreman.penentuan_lokasi'),
                                                    'icon' => 'bi-geo-alt',
                                                    'color' => 'info'
                                                ];
                                                $totalNotifCount += $bmPlot;
                                            }
                                            
                                            $bmRevisi = \App\Models\BarangMasuk::where('status', 'ditolak')->count();
                                            if($bmRevisi > 0) {
                                                $notifications[] = [
                                                    'title' => 'Revisi Barang Masuk',
                                                    'message' => "$bmRevisi input barang ditolak SPV, perlu direvisi.",
                                                    'link' => route('foreman.input_barang'),
                                                    'icon' => 'bi-exclamation-triangle',
                                                    'color' => 'danger'
                                                ];
                                                $totalNotifCount += $bmRevisi;
                                            }
                                            
                                            $bkRevisi = \App\Models\BarangKeluar::where('status_proses', 'ditolak')->count();
                                            if($bkRevisi > 0) {
                                                $notifications[] = [
                                                    'title' => 'Revisi Request Keluar',
                                                    'message' => "$bkRevisi request keluar ditolak SPV, perlu direvisi.",
                                                    'link' => route('foreman.request_keluar'),
                                                    'icon' => 'bi-exclamation-triangle',
                                                    'color' => 'danger'
                                                ];
                                                $totalNotifCount += $bkRevisi;
                                            }
                                        } 
                                        elseif($role === 'operator') {
                                            $tugasMasuk = \App\Models\BarangMasuk::where('status', 'diproses_operator')->count();
                                            if($tugasMasuk > 0) {
                                                $notifications[] = [
                                                    'title' => 'Tugas Penempatan',
                                                    'message' => "$tugasMasuk barang baru perlu ditempatkan ke rak.",
                                                    'link' => route('operator.tugas_penempatan'),
                                                    'icon' => 'bi-box-arrow-in-down',
                                                    'color' => 'success'
                                                ];
                                                $totalNotifCount += $tugasMasuk;
                                            }
                                            
                                            $tugasKeluar = \App\Models\BarangKeluar::where('status_proses', 'approved')->count();
                                            if($tugasKeluar > 0) {
                                                $notifications[] = [
                                                    'title' => 'Tugas Pengeluaran',
                                                    'message' => "$tugasKeluar request barang perlu dikeluarkan.",
                                                    'link' => route('operator.tugas_pengeluaran'),
                                                    'icon' => 'bi-truck',
                                                    'color' => 'warning'
                                                ];
                                                $totalNotifCount += $tugasKeluar;
                                            }
                                        } 
                                        elseif($role === 'manager_ppc') {
                                            $stokTipis = \App\Models\BarangMasuk::where('qty', '<', 10)->count();
                                            if($stokTipis > 0) {
                                                $notifications[] = [
                                                    'title' => 'Stok Menipis',
                                                    'message' => "$stokTipis item stok di bawah batas aman (<10).",
                                                    'link' => route('manager.laporan_stok'),
                                                    'icon' => 'bi-bar-chart-fill',
                                                    'color' => 'danger'
                                                ];
                                                $totalNotifCount += $stokTipis;
                                            }
                                        }
                                    }
                                @endphp

                                <li class="nav-item dropdown me-3">
                                    <a class="nav-link active dropdown-toggle text-gray-600 position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false" onclick="document.getElementById('notifBadge') ? document.getElementById('notifBadge').style.display = 'none' : null; localStorage.setItem('last_seen_notif_{{ auth()->user()->id }}', '{{ $totalNotifCount }}');">
                                        <i class="bi bi-bell fs-4"></i>
                                        @if($totalNotifCount > 0)
                                            <span class="badge bg-danger rounded-pill notification-badge" id="notifBadge" style="display: none;">{{ $totalNotifCount }}</span>
                                            <script>
                                                if(localStorage.getItem('last_seen_notif_{{ auth()->user()->id }}') !== '{{ $totalNotifCount }}') {
                                                    document.getElementById('notifBadge').style.display = 'inline-block';
                                                }
                                            </script>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-lg-end shadow-sm" aria-labelledby="dropdownMenuButton" style="min-width: 320px; max-height: 400px; overflow-y: auto;">
                                        <li><h6 class="dropdown-header border-bottom">Notifikasi Sistem</h6></li>
                                        @if(count($notifications) > 0)
                                            @foreach($notifications as $notif)
                                                <li>
                                                    <a class="dropdown-item py-3 border-bottom" href="{{ $notif['link'] }}">
                                                        <div class="d-flex align-items-start">
                                                            <div class="me-3 mt-1">
                                                                <i class="bi {{ $notif['icon'] }} text-{{ $notif['color'] }} fs-4"></i>
                                                            </div>
                                                            <div class="name flex-grow-1">
                                                                <h6 class="mb-1 text-{{ $notif['color'] }}">{{ $notif['title'] }}</h6>
                                                                <p class="mb-0 text-sm text-dark text-wrap" style="white-space: normal; line-height: 1.4;">{{ $notif['message'] }}</p>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                            @endforeach
                                        @else
                                            <li>
                                                <div class="dropdown-item text-center text-muted py-4">
                                                    <i class="bi bi-check-circle fs-2 d-block mb-2 text-success"></i>
                                                    Tidak ada notifikasi baru.
                                                </div>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            </ul>

                            <div class="dropdown">
                                <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="user-menu d-flex">
                                        <div class="user-name text-end me-3">
                                            @auth
                                                <h6 class="mb-0 text-gray-600">{{ Auth::user()->name }}</h6>
                                                <p class="mb-0 text-sm text-muted text-uppercase" style="font-size: 0.75rem;">
                                                    {{ str_replace('_', ' ', Auth::user()->role) }}
                                                </p>
                                            @else
                                                <h6 class="mb-0 text-gray-600">Guest</h6>
                                            @endauth
                                        </div>
                                        <div class="user-img d-flex align-items-center">
                                            <div class="avatar avatar-md"><img src="https://zuora-daff.github.io/mazer-bs5/assets/compiled/jpg/1.jpg" alt="avatar" /></div>
                                        </div>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 11rem">
                                    @auth
                                        <li><h6 class="dropdown-header">Halo, {{ Auth::user()->name }}!</h6></li>
                                        <li><hr class="dropdown-divider" /></li>
                                        <li>
                                            <form id="formLogout" action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-danger"><i class="icon-mid bi bi-box-arrow-left me-2"></i> Logout</button>
                                            </form>
                                        </li>
                                    @endauth
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
            </header>

            <div class="main-content px-4 px-md-5 pt-3">
                @yield('content')
            </div>

            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start"><p>2026 &copy; Bug Clear Sistem Informasi Universitas Darma Persada</p></div>
                    <div class="float-end"><p>Crafted with <span class="text-danger"><i class="bi bi-heart-fill icon-mid"></i></span> by Zainal Arivin (NIM: 2023240012)</p></div>
                </div>
            </footer>
        </div>
    </div>

    <!-- SCRIPTS LENGKAP -->
    <script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/static/js/components/dark.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="{{ asset('assets/compiled/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>  {{-- TAMBAHKAN INI --}}
    

    <script>
        // Setup CSRF Token for Axios globally
        const token = document.head.querySelector('meta[name="csrf-token"]');
        if (token) { axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content; }

        // Script untuk konfirmasi Logout menggunakan SweetAlert2
        const logoutForm = document.getElementById('formLogout');
        if (logoutForm) {
            logoutForm.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin logout?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#435ebe',
                    cancelButtonColor: '#cd201f',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) { this.submit(); }
                });
            });
        }

        // Logika Flatpickr Dark/Light Mode
        const themeToggle = document.getElementById('toggle-dark');
        const fpDarkTheme = document.getElementById('flatpickr-dark-theme');
        if (themeToggle && fpDarkTheme) {
            themeToggle.addEventListener('change', function() {
                if(this.checked) { fpDarkTheme.removeAttribute('disabled'); } 
                else { fpDarkTheme.setAttribute('disabled', 'true'); }
            });
            if(document.documentElement.getAttribute('data-bs-theme') === 'dark') { 
                fpDarkTheme.removeAttribute('disabled'); 
            }
        }

        // ===== Smooth scroll + auto-highlight menu sidebar =====
        document.addEventListener('DOMContentLoaded', function () {
            const headerEl = document.querySelector('.navbar-top');
            const headerOffset = headerEl ? headerEl.offsetHeight + 20 : 100;

            function smoothScrollToHash(hash) {
                const target = document.querySelector(hash);
                if (!target) return;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerOffset;
                window.scrollTo({ top: targetPosition, behavior: 'smooth' });
            }

            function setActiveMenu(activeLi) {
                document.querySelectorAll('.sidebar-item').forEach(li => li.classList.remove('active'));
                if (activeLi) activeLi.classList.add('active');
            }

            if (window.location.hash) {
                setTimeout(function () {
                    smoothScrollToHash(window.location.hash);
                }, 150);
            }

            document.querySelectorAll('.sidebar-link').forEach(function (link) {
                const href = link.getAttribute('href');
                if (!href || href.indexOf('#') === -1) return;

                link.addEventListener('click', function (e) {
                    const hashIndex = href.indexOf('#');
                    const linkPath = href.substring(0, hashIndex);
                    const hash = href.substring(hashIndex);
                    const currentPath = window.location.origin + window.location.pathname;

                    if (linkPath === '' || linkPath === currentPath || linkPath === window.location.pathname) {
                        e.preventDefault();
                        history.pushState(null, null, hash);
                        smoothScrollToHash(hash);
                        setActiveMenu(link.closest('.sidebar-item'));
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>