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
            border-radius: 6px;
            padding: 8px 20px;
            transition: all 0.3s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #1a58d8;
            border-color: #1a58d8;
        }

        .profile-image {
            width: 100%;
            max-width: 150px;
            /* Atur batas maksimal */
            aspect-ratio: 1 / 1;
            /* Selalu persegi */
            object-fit: cover;
            border-radius: 50%;
            /* Bulat sempurna */
            display: block;
        }

        .navbar-image {
            width: 100%;
            max-width: 40px;
            /* Ukuran maksimum di navbar */
            aspect-ratio: 1 / 1;
            /* Biar selalu persegi */
            object-fit: cover;
            /* Potong ke bagian tengah gambar */
            border-radius: 50%;
            /* Kotak, tidak bulat */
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
                <a class="nav-link collapsed" href="nilai">
                    <i class="bi bi-list-check"></i>
                    <span>Rekap Nilai</span>
                </a>
            </li><!-- End Rekap Tugas Nav -->

            <li class="nav-heading">Pages</li>

            <li class="nav-item">
                <a class="nav-link" href="profil">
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
            <h1>Profil</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">User</li>
                    <li class="breadcrumb-item active">Profil</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section profile">
            <div class="row">
                <div class="col-xl-4">

                    <div class="card">
                        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                            @php
                                $gambar =
                                    $user->gambar && file_exists(storage_path('app/public/' . $user->gambar))
                                        ? asset('storage/' . $user->gambar)
                                        : asset('images/default.jpg');
                            @endphp

                            <div class="text-center">
                                <img src="{{ $gambar }}" alt="Foto Profil" class="profile-image mt-2">
                            </div>

                            <h2 class="mt-2">{{ $user->nama }}</h2>
                            <div class="fst-italic fs-6">{{ $user->email }}</div>
                            @php
                                function formatLink($url)
                                {
                                    if (!$url) {
                                        return '#';
                                    } // Kalau kosong
                                    if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0) {
                                        return $url;
                                    }
                                    return 'https://' . $url;
                                }
                            @endphp

                            <div class="social-links mt-2">
                                <a href="{{ formatLink($user->twitter) }}" target="_blank" class="twitter"><i
                                        class="bi bi-twitter"></i></a>
                                <a href="{{ formatLink($user->facebook) }}" target="_blank" class="facebook"><i
                                        class="bi bi-facebook"></i></a>
                                <a href="{{ formatLink($user->instagram) }}" target="_blank" class="instagram"><i
                                        class="bi bi-instagram"></i></a>
                                <a href="{{ formatLink($user->linkedin) }}" target="_blank" class="linkedin"><i
                                        class="bi bi-linkedin"></i></a>
                            </div>

                            <div class="text-body-tertiary fst-italic mt-2 fs-6 text-center">Bergabung Sejak
                                {{ $user->created_at }}
                            </div>

                        </div>
                    </div>

                </div>

                <div class="col-xl-8">

                    <div class="card">
                        <div class="card-body pt-3">
                            <!-- Bordered Tabs -->
                            <ul class="nav nav-tabs nav-tabs-bordered">

                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab"
                                        data-bs-target="#profile-overview">Ringkasan</button>
                                </li>

                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit
                                        Profil</button>
                                </li>

                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab"
                                        data-bs-target="#profile-change-password">Ubah Password</button>
                                </li>

                            </ul>
                            <div class="tab-content pt-2">

                                <div class="tab-pane fade show active profile-overview" id="profile-overview">

                                    <h5 class="card-title">Identitas</h5>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label ">NIS</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->nis }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label ">Nama Lengkap</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->nama }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label ">Jenis Kelamin</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->jk }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">Email</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->email }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">Kelas|Jurusan</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->jurusan }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">No Telpon</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->no_telpon }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">Instagram</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->instagram }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">Twitter</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->twitter }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">Facebook</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->facebook }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">Linkedin</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->linkedin }}</div>
                                    </div>

                                </div>

                                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <!-- Profile Edit Form -->
                                    <form id="formEditProfil" action="{{ route('user.update', Auth::user()->id) }}"
                                        method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="row mb-3">
                                            <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Foto
                                                Profil</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="gambar" type="file" class="form-control"
                                                    id="gambar" value="{{ Auth::user()->gambar }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="fullName" class="col-md-4 col-lg-3 col-form-label">NIS</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="nis" type="text" class="form-control"
                                                    id="nis" value="{{ Auth::user()->nis }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Nama
                                                Lengkap</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="nama" type="text" class="form-control"
                                                    id="nama" value="{{ Auth::user()->nama }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-md-4 col-lg-3 col-form-label">Jenis Kelamin</label>
                                            <div class="col-md-8 col-lg-9">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="jk"
                                                        id="jk_l" value="Laki-laki"
                                                        {{ Auth::user()->jk == 'Laki-laki' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="jk_l">Laki-laki</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="jk"
                                                        id="jk_p" value="Perempuan"
                                                        {{ Auth::user()->jk == 'Perempuan' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="jk_p">Perempuan</label>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row mb-3">
                                            <label for="fullName"
                                                class="col-md-4 col-lg-3 col-form-label">Email</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="email" type="text" class="form-control"
                                                    id="email" value="{{ Auth::user()->email }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="fullName"
                                                class="col-md-4 col-lg-3 col-form-label">Jurusan</label>
                                            <div class="col-md-8 col-lg-9">
                                                <select name="jurusan" id="jurusan" class="form-control" required>
                                                    <option selected disabled>Pilih Jurusan</option>
                                                    @foreach ($jurusan as $j)
                                                        <option value="{{ $j->nama_jurusan }}"
                                                            {{ old('jurusan', $user->jurusan) == $j->nama_jurusan ? 'selected' : '' }}>
                                                            {{ $j->nama_jurusan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="fullName" class="col-md-4 col-lg-3 col-form-label">No
                                                Telpon</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="no_telpon" type="text" class="form-control"
                                                    id="no_telpon" value="{{ Auth::user()->no_telpon }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="Instagram" class="col-md-4 col-lg-3 col-form-label">Instagram
                                            </label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="instagram" type="text" class="form-control"
                                                    id="Instagram" value="{{ Auth::user()->instagram }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="Twitter" class="col-md-4 col-lg-3 col-form-label">Twitter
                                            </label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="twitter" type="text" class="form-control"
                                                    id="Twitter" value="{{ Auth::user()->twitter }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="Facebook" class="col-md-4 col-lg-3 col-form-label">Facebook
                                            </label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="facebook" type="text" class="form-control"
                                                    id="Facebook" value="{{ Auth::user()->facebook }}">
                                            </div>
                                        </div>


                                        <div class="row mb-3">
                                            <label for="Linkedin" class="col-md-4 col-lg-3 col-form-label">Linkedin
                                            </label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="linkedin" type="text" class="form-control"
                                                    id="Linkedin" value="{{ Auth::user()->linkedin }}">
                                            </div>
                                        </div>

                                        <div class="text-center">
                                            <button type="submit"
                                                class="bg-white text-navy border-navy py-1 px-3 rounded-2">Simpan
                                                Perubahan</button>
                                        </div>
                                    </form><!-- End Profile Edit Form -->

                                </div>

                                <div class="tab-pane fade pt-3" id="profile-change-password">
                                    <!-- Change Password Form -->
                                    <form method="POST" action="{{ route('user.ubah.password') }}" id="formUbahPassword">

                                        @csrf

                                        <div class="row mb-3">
                                            <label for="currentPassword"
                                                class="col-md-4 col-lg-3 col-form-label">Password Saat Ini</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="password" type="password" class="form-control"
                                                    id="currentPassword" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">Password
                                                Baru</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="newpassword" type="password" class="form-control"
                                                    id="newPassword" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="renewPassword"
                                                class="col-md-4 col-lg-3 col-form-label">Masukkan
                                                Kembali Password Baru</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="renewpassword" type="password" class="form-control"
                                                    id="renewPassword" required>
                                            </div>
                                        </div>

                                        <div class="text-center">
                                            <button type="submit"
                                                class="bg-white text-navy border-navy py-1 px-3 rounded-2">
                                                Ubah Password
                                            </button>
                                        </div>
                                    </form>

                                </div>

                            </div><!-- End Bordered Tabs -->

                        </div>
                    </div>

                </div>
            </div>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#formEditProfil').on('submit', function(e) {
                e.preventDefault(); // cegah submit default

                let formData = new FormData(this); // ambil data form

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Profil berhasil diperbarui',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Update Ringkasan dengan nilai baru dari form
                                $('#profile-overview .row:contains("NIS") .col-lg-9')
                                    .text($('#nis').val());
                                $('#profile-overview .row:contains("Nama Lengkap") .col-lg-9')
                                    .text($('#nama').val());
                                $('#profile-overview .row:contains("Jenis Kelamin") .col-lg-9')
                                    .text($('input[name="jk"]:checked').val());
                                $('#profile-overview .row:contains("Email") .col-lg-9')
                                    .text($('#email').val());
                                $('#profile-overview .row:contains("Jurusan") .col-lg-9')
                                    .text($('#jurusan option:selected').text());
                                $('#profile-overview .row:contains("No Telpon") .col-lg-9')
                                    .text($('#no_telpon').val());
                                $('#profile-overview .row:contains("Instagram") .col-lg-9')
                                    .text($('#Instagram').val());
                                $('#profile-overview .row:contains("Twitter") .col-lg-9')
                                    .text($('#Twitter').val());
                                $('#profile-overview .row:contains("Facebook") .col-lg-9')
                                    .text($('#Facebook').val());
                                $('#profile-overview .row:contains("Linkedin") .col-lg-9')
                                    .text($('#Linkedin').val());

                                // Ganti gambar profil jika ada file baru dipilih
                                if ($('#gambar')[0].files.length > 0) {
                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        $('img[alt="Foto Profil"]').attr('src', e
                                            .target.result);
                                    };
                                    reader.readAsDataURL($('#gambar')[0].files[0]);
                                }

                                // Pindahkan ke tab Ringkasan
                                const tabTrigger = document.querySelector(
                                    '[data-bs-target="#profile-overview"]');
                                if (tabTrigger) {
                                    tabTrigger.click();
                                }
                            }
                        });
                    },


                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat memperbarui profil.',
                        });
                    }
                });
            });
        });
    </script>

    <script>
        $('#formUbahPassword').on('submit', function(e) {
            e.preventDefault();

            const form = $(this);
            const formData = form.serialize();

            $.ajax({
                url: form.attr('action'),
                method: form.attr('method'),
                data: formData,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Password berhasil diubah.',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form[0].reset(); // Kosongkan input setelah berhasil
                        }
                    });
                },
                error: function(xhr) {
                    // Ambil pesan error dari Laravel (validasi atau gagal login)
                    let errorMessage = 'Terjadi kesalahan saat mengubah password.';

                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        errorMessage = Object.values(errors).join('\n');
                    } else if (xhr.responseText.includes('Password saat ini salah')) {
                        errorMessage = 'Password saat ini salah.';
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: errorMessage,
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    </script>

</body>

</html>
