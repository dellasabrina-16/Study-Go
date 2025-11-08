<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Dashboard</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="/Template/assets/img/favicon.png" rel="icon">
    <link href="/Template/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="/Template/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/Template/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/Template/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="/Template/assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="/Template/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="/Template/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="/Template/assets/vendor/simple-datatables/style.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="/Template/assets/css/style.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.21.2/dist/sweetalert2.min.css">
    <style>
        .bg-navy {
            background-color: #012970;
        }

        .bg-blue {
            background-color: #3F72AF;
        }

        .bg-light-blue {
            background-color: #F3F8FF;
        }

        .text-navy {
            color: #012970;
        }

        .text-blue {
            color: #3F72AF;
        }

        .text-primary {
            color: #246bfd;
        }

        .text-light-blue {
            color: #cfe2ff;
        }

        .text-70 {
            font-size: 70px;
        }

        .text-50 {
            font-size: 50px;
        }

        .text-30 {
            font-size: 30px;
        }

        .text-25 {
            font-size: 25px;
        }

        .text-18 {
            font-size: 20px;
        }

        .text-18 {
            font-size: 18px;
        }

        .border-navy {
            border: 1px solid #012970;
        }

        .hover-navy:hover {
            color: #012970;
        }

        .three-dots-wrapper {
            position: relative;
            display: inline-block;
        }

        /* Panel fullscreen */
        .fullscreen-panel {
            display: none;
            position: fixed;
            top: 70px;
            left: 0;
            width: 100vw;
            background-color: rgba(17, 45, 78, 0.8);
            padding: 40px 20px;
            z-index: 999;
            text-align: center;
            pointer-events: none;
            /* Disable interaction with panel when not shown */
        }

        /* Show the panel when hovering the icon */
        .three-dots-wrapper:hover .fullscreen-panel {
            display: block;
            pointer-events: auto;
            /* Enable interaction when shown */
        }

        /* Panel disappears if not hovering the icon or panel */
        .three-dots-wrapper:hover .fullscreen-panel,
        .fullscreen-panel:hover {
            display: block;
            pointer-events: auto;
            /* Enable interaction when hovering the panel */
        }

        /* Icon grid styles */
        .icon-grid {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 40px;
        }

        .icon-grid a {
            font-size: 2rem;
            text-decoration: none;
            transition: transform 0.2s;
        }

        .icon-grid a:hover {
            transform: scale(1.2);
        }

        .hover-scale:hover {
            transform: scale(1.2);
        }

        .profile-container {
            position: relative;
            display: inline-block;
        }

        .profile-panel {
            display: none;
            position: absolute;
            top: 100%;
            left: -100px;
            padding: 10px;
            z-index: 100;
            min-width: 140px;
            background-color: white;
        }

        .profile-container:hover .profile-panel {
            display: block;
        }

        .profile-panel .button {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            border: none;
            background-color: white;
        }

        .profile-panel .button:hover {
            background-color: #cfe2ff;
            border-radius: 10px;
            padding-left: 10px;
            padding-right: 10px;
        }


        .form-card {
            background: #f9fafe;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .form-card h3 {
            font-size: 28px;
            font-weight: 600;
            color: #246bfd;
        }

        .form-card .subtitle {
            font-size: 16px;
            color: #6c757d;
        }

        .form-label {
            font-weight: 500;
            font-size: 16px;
            color: #343a40;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #dbe2ef;
            transition: all 0.3s ease-in-out;
        }

        .form-control:focus {
            border-color: #246bfd;
            box-shadow: 0 0 0 0.2rem rgba(36, 107, 253, 0.15);
        }

        .btn-primary {
            background-color: #246bfd;
            border-color: #246bfd;
            font-weight: 500;
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.3s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #1a58d8;
            border-color: #1a58d8;
        }

        .navbar-image {
            width: 100%;
            max-width: 40px;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }
    </style>

    <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="index.html" class="logo d-flex align-items-center">
                <img src="/Template/assets/img/logo.png" alt="">
                <span class="d-none d-lg-block">StudyGo</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">

                <li class="nav-item dropdown pe-3">

                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#"
                        data-bs-toggle="dropdown">
                        @php
                            $gambar =
                                $user->gambar && file_exists(storage_path('app/public/' . $user->gambar))
                                    ? asset('storage/' . $user->gambar)
                                    : asset('images/default.jpg');
                        @endphp

                        <div class="text-center">
                            <img src="{{ $gambar }}" alt="Foto Profil" class="navbar-image">

                        </div>
                        <span class="d-none d-md-block dropdown-toggle ps-2">{{ $user->nama }}</span>
                    </a><!-- End Profile Iamge Icon -->

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                        <li class="dropdown-header">
                            <h6>{{ $user->nama }}</h6>
                            <span class="fst-italic fs-6">{{ $user->email }}</span>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="profil">
                                <i class="bi bi-person"></i>
                                <span>Profil Saya</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                class="d-flex align-items-center">
                                @csrf
                                {{-- type="submit"  -> untuk alert --}}
                                <button type="submit" class="dropdown-item d-flex align-items-center" href="#">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Sign Out</span>
                                </button>
                            </form>
                        </li>

                    </ul><!-- End Profile Dropdown Items -->
                </li><!-- End Profile Nav -->

            </ul>
        </nav><!-- End Icons Navigation -->

    </header><!-- End Header -->

    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">

        <ul class="sidebar-nav" id="sidebar-nav">

            <li class="nav-item">
                <a class="nav-link collapsed" href="/user/dashboard">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li><!-- End Dashboard Nav -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="modul">
                    <i class="bi bi-journal-text"></i>
                    <span>Modul</span>
                </a>
            </li><!-- End Modul Nav -->

            <li class="nav-item">
                <a class="nav-link" href="nilai">
                    <i class="bi bi-list-check"></i>
                    <span>Rekap Nilai</span>
                </a>
            </li><!-- End Rekap Tugas Nav -->

            <li class="nav-heading">Pages</li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="profil">
                    <i class="bi bi-person"></i>
                    <span>Profil</span>
                </a>
            </li><!-- End Profil Page Nav -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="/register">
                    <i class="bi bi-card-list"></i>
                    <span>Register</span>
                </a>
            </li><!-- End Register Page Nav -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="/login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Login</span>
                </a>
            </li><!-- End Login Page Nav -->

        </ul>

    </aside><!-- End Sidebar-->

    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Nilai</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">User</li>
                    <li class="breadcrumb-item active">Nilai</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section dashboard">

            <div class="card">
                {{-- <div class="filter">
                    <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                            <h6>Filter</h6>
                        </li>

                        <li><a class="dropdown-item" href="#">Today</a></li>
                        <li><a class="dropdown-item" href="#">This Month</a></li>
                        <li><a class="dropdown-item" href="#">This Year</a></li>
                    </ul>
                </div> --}}

                <div class="card-body">
                    <h5 class="card-title">Rekap dan Detail Nilai Praktik</h5>

                    <div class="container py-4">
                        <div class="row g-4">
                            @foreach ($penilaians as $penilaian)
                                <div class="col-md-4 d-flex">


                                    <div class="card w-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative hover-shadow transition"
                                        style="min-height: 100%;">
                                        <div class="p-3 bg-white d-flex flex-column justify-content-between"
                                            style="flex-grow: 1;">
                                            <div>
                                                <h6
                                                    class="fw-bold fs-4 text-navy text-center text-uppercase mb-1 text-truncate">
                                                    {{ $penilaian->modul->judul_modul ?? '-' }}
                                                </h6>
                                                <h5 class="fw-semibold mb-1 text-center text-truncate">
                                                    {{ $penilaian->tugas->judul_tugas ?? '-' }}
                                                </h5>
                                                <div class="text-primary text-50 text-center">
                                                    {{ $penilaian->nilai ?? '-' }}
                                                </div>
                                                <div class="text-center fst-italic text-body-tertiary ">
                                                    {{ $penilaian->status ?? 'Belum Dikoreksi' }}</div>

                                            </div>
                                            <div class="mt-2 card-footer ">
                                                <p class="text-danger small text-center">
                                                    <i class="bi bi-pin-angle-fill"></i> Catatan:
                                                </p>
                                                <p class="small text-center">
                                                    {{ $penilaian->catatan ?? '-' }}
                                                </p>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div><!-- End Recent Activity -->
        </section>

    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="copyright">
            &copy; 2D (Della & Disya) 2025 - Tugas Akhir Kelas XI.
        </div>
        {{-- <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
        </div> --}}
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="/Template/assets/vendor/apexcharts/apexcharts.min.js"></script>
    <script src="/Template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/Template/assets/vendor/chart.js/chart.umd.js"></script>
    <script src="/Template/assets/vendor/echarts/echarts.min.js"></script>
    <script src="/Template/assets/vendor/quill/quill.js"></script>
    <script src="/Template/assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="/Template/assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="/Template/assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="/Template/assets/js/main.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('logout-button').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin logout?',
                text: "Kamu akan keluar dari aplikasi.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, logout!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        });
    </script>

    @if (session('logout_success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Logout Berhasil',
                text: '{{ session('logout_success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif --}}

</body>

</html>
