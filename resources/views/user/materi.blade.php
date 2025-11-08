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

                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                        @php
                            $gambar = $user->gambar && file_exists(storage_path('app/public/' . $user->gambar))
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
                <a class="nav-link" href="/user/modul">
                    <i class="bi bi-journal-text"></i>
                    <span>Modul</span>
                </a>
            </li><!-- End Modul Nav -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="/user/nilai">
                    <i class="bi bi-list-check"></i>
                    <span>Rekap Nilai</span>
                </a>
            </li><!-- End Rekap Tugas Nav -->

            <li class="nav-heading">Pages</li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="/user/profil">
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
            <h1 class="fs-2">{{ $modul->judul_modul }}</h1>
            <nav class="mt-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="bi bi-bookmarks text-navy"></i> {{ $modul->jurusan }}</li>
                    <li class="breadcrumb-item text-danger active"><i class="bi bi-clock text-navy"></i> Deadline:
                        {{ \Carbon\Carbon::parse($modul->deadline)->translatedFormat('l, d F Y') }}
                    </li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section dashboard mt-4">
            <div class="card bg-white">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8">
                            <ul class="nav nav-tabs nav-tabs-bordered mt-3" id="borderedTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="deskripsi-tab" data-bs-toggle="tab"
                                        data-bs-target="#bordered-deskripsi" type="button" role="tab"
                                        aria-controls="deskripsi" aria-selected="true">Deskripsi</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="materi-tab" data-bs-toggle="tab"
                                        data-bs-target="#bordered-materi" type="button" role="tab"
                                        aria-controls="materi" aria-selected="false">Materi & Tugas</button>
                                </li>
                            </ul>
                            <div class="tab-content pt-2" id="borderedTabContent">
                                <div class="tab-pane fade show active" id="bordered-deskripsi" role="tabpanel"
                                    aria-labelledby="deskripsi-tab">
                                    <p>
                                        {{ $modul->deskripsi_modul }}
                                    </p>
                                </div>
                                <div class="tab-pane fade" id="bordered-materi" role="tabpanel"
                                    aria-labelledby="materi-tab">
                                    <div class="">
                                        <div class="text-20 text-navy">Materi</div>

                                        @forelse($modul->materi as $materi)
                                            <div class="card bg-light-blue my-3">
                                                <div class="container m-3">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <div>
                                                                {{ $loop->iteration }}
                                                                <i class="bi bi-play-circle text-navy mx-4"></i>
                                                                <a href="{{ route('user.open-materi', ['id' => $modul->id, 'materi_id' => $materi->id]) }}"
                                                                    class="">
                                                                    {{ $materi->judul_materi }}
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="col-2">
                                                            <div class="float-end me-5">
                                                                {{-- <i class="bi bi-lock"></i> --}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-muted">Belum ada materi</div>
                                        @endforelse

                                        <div class="mt-4">
                                            <div class="text-20 text-navy">Tugas Praktik</div>
                                            @forelse($modul->tugas as $tugas)
                                                <div class="card bg-light-blue my-3">
                                                    <div class="container m-3">
                                                        <div class="row">
                                                            <div class="col-10">
                                                                <div>
                                                                    <i
                                                                        class="bi bi-journal-check text-danger fs-4 me-4"></i>
                                                                    <a href="{{ route('user.open-materi', ['id' => $modul->id, 'tugas_id' => $tugas->id]) }}"
                                                                        class="">
                                                                        {{ $tugas->judul_tugas }}
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="col-2">
                                                                <div class="float-end me-5">
                                                                    {{-- <i class="bi bi-lock"></i> --}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="text-muted">Belum ada tugas</div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div><!-- End Bordered Tabs -->
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-white card-thumbnail mt-3">
                                <div class="container">
                                    <img class="img-fluid my-4" src="{{ asset($modul->gambar) }}" alt="Gambar">

                                    <table class="table">
                                        <tbody class="text-20">
                                            <tr>
                                                <td>
                                                    <div class="text-navy text-20 fw-semibold">Detail Modul</div>
                                                </td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td><i class="bi bi-book  text-navy"></i> <span
                                                        class="text-15 text-navy">Materi</span></td>
                                                <td class="text-end">
                                                    <div class="text-navy">{{ $modul->materis->count() }}
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><i class="bi bi-journal-check  text-navy"></i> <span
                                                        class="text-15 text-navy">Tugas</span></td>
                                                <td class="text-end">
                                                    <div class="text-navy">{{ $modul->tugas->count() }}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><i class="bi bi-graph-up  text-navy"></i> <span
                                                        class="text-15 text-navy">Level</span></td>
                                                <td class="text-end">
                                                    <div class="text-navy">{{ $modul->level }}</div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- End Recent Activity -->
        </section>

    </main><!-- End #main -->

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

</body>

</html>
