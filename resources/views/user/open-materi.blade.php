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
            border-radius: 6px;
            padding: 8px 20px;
            transition: all 0.3s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #1a58d8;
            border-color: #1a58d8;
        }

        .hover-button-navy:hover {
            background-color: #012970 !important;
            color: white !important;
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
            {{-- <nav class="mt-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="bi bi-bookmarks text-navy"></i> {{ $modul->jurusan }}</li>
                    <li class="breadcrumb-item text-danger active"><i class="bi bi-clock text-navy"></i> Deadline:
                        {{ \Carbon\Carbon::parse($modul->deadline)->translatedFormat('l, d F Y') }}</li>
                </ol>
            </nav> --}}
        </div><!-- End Page Title -->

        <section class="section dashboard mt-4">
            <div class="card bg-white">
                <div class="container">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mt-3">
                                <div class="text-navy text-20">Materi</div>
                                @foreach ($modul->materi as $materi)
                                    <div class="bg-light-blue rounded-2 text-navy text-20 p-2 mt-2 materi-item"
                                        data-judul="{{ $materi->judul_materi }}"
                                        data-deskripsi="{{ $materi->deskripsi_singkat }}"
                                        data-url="{{ $materi->url_video_youtube }}">
                                        <div class="row">
                                            <div class="col-md-2 my-auto"><i class="bi bi-play-circle text-25"></i></div>
                                            <div class="col-md-10 "><button
                                                    class="text-primary text-start bg-light-blue border-0">{{ $materi->judul_materi }}</button>
                                            </div>
                                        </div>


                                    </div>
                                @endforeach

                                <div class="text-navy text-20 mt-5">Tugas Praktik</div>
                                <div class="mb-5">
                                    @forelse($modul->tugas as $tugas)
                                        <div class="bg-light-blue rounded-2 text-danger text-20 p-2 mt-2 tugas-item"
                                            data-id="{{ $tugas->id }}" data-judul="{{ $tugas->judul_tugas }}"
                                            data-deskripsi="{{ $tugas->deskripsi_tugas }}">
                                            <div class="row">
                                                <div class="col-md-2 my-auto"><i
                                                        class="bi bi-clipboard2-check text-30"></i>
                                                </div>
                                                <div class="col-md-10"><button
                                                        class="text-primary text-start bg-light-blue border-0">{{ $tugas->judul_tugas }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-muted">Belum ada tugas</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="mt-4 card rounded-2 shadow bg-white px-3 py-2">
                                <div id="judulMateri" class="text-navy text-30">
                                    @if ($materiTerpilih)
                                        {{ $materiTerpilih->judul_materi }}
                                    @elseif ($tugasTerpilih)
                                        {{ $tugasTerpilih->judul_tugas }}
                                    @else
                                        Pilih materi atau tugas terlebih dahulu
                                    @endif
                                </div>

                                <div id="deskripsiMateri" class="text-20 mb-4">
                                    @if ($materiTerpilih)
                                        {{ $materiTerpilih->deskripsi_singkat }}
                                    @elseif ($tugasTerpilih)
                                        {{ $tugasTerpilih->deskripsi_tugas ?? 'Deskripsi belum tersedia.' }}
                                    @else
                                        &nbsp;
                                    @endif
                                </div>

                                <div id="tombolKumpulTugas" class="mb-2"
                                    style="{{ $tugasTerpilih ? '' : 'display:none;' }}">
                                    <a id="linkKumpulTugas" href="#"
                                        class="text-navy bg-white rounded-2 border-navy py-1 px-3 hover-button-navy">
                                        Kumpulkan Tugas
                                    </a>
                                </div>

                                @php
                                    use Illuminate\Support\Str;
                                    $getYoutubeId = function ($url) {
                                        if (Str::contains($url, 'v=')) {
                                            return Str::after($url, 'v=');
                                        } elseif (Str::contains($url, 'youtu.be/')) {
                                            return Str::after($url, 'youtu.be/');
                                        }
                                        return null;
                                    };
                                @endphp

                                <div class="mx-auto" id="containerVideo"
                                    style="{{ $materiTerpilih ? '' : 'display:none;' }}">
                                    <iframe id="videoMateri" width="600" height="400"
                                        src="https://www.youtube.com/embed/{{ $getYoutubeId($materiTerpilih->url_video_youtube ?? '') }}"
                                        allowfullscreen></iframe>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const materiItems = document.querySelectorAll('.materi-item');
            const tugasItems = document.querySelectorAll('.tugas-item');
            const linkKumpulTugas = document.getElementById('linkKumpulTugas');
            const modulId = {{ $modul->id }};

            // Handler untuk materi
            materiItems.forEach(item => {
                item.addEventListener('click', function() {
                    const judul = this.dataset.judul;
                    const deskripsi = this.dataset.deskripsi;
                    const url = this.dataset.url;

                    document.getElementById('judulMateri').innerText = judul;
                    document.getElementById('deskripsiMateri').innerText = deskripsi;
                    document.getElementById('tombolKumpulTugas').style.display = 'none';

                    // Tampilkan video
                    document.getElementById('containerVideo').style.display = 'block';

                    // Ambil video ID dari URL dan masukkan ke iframe YouTube
                    const videoId = getYoutubeId(url);
                    document.getElementById('videoMateri').src = videoId ?
                        `https://www.youtube.com/embed/${videoId}` :
                        '';
                });
            });

            // Handler untuk tugas
            tugasItems.forEach(item => {
                item.addEventListener('click', function() {
                    const judul = this.dataset.judul;
                    const deskripsi = this.dataset.deskripsi;
                    const tugasId = this.dataset.id;

                    document.getElementById('judulMateri').innerText = judul;
                    document.getElementById('deskripsiMateri').innerText = deskripsi;
                    document.getElementById('tombolKumpulTugas').style.display = 'block';

                    // Buat link dengan modul_id dan tugas_id
                    linkKumpulTugas.href =
                        `/user/pengumpulantugas?modul_id=${modulId}&tugas_id=${tugasId}`;

                    // Sembunyikan video
                    document.getElementById('containerVideo').style.display = 'none';
                    document.getElementById('videoMateri').src = '';
                });
            });

            // Fungsi ekstrak ID dari URL YouTube
            function getYoutubeId(url) {
                const regex = /(?:\?v=|\/embed\/|\.be\/)([a-zA-Z0-9_-]{11})/;
                const match = url.match(regex);
                return match ? match[1] : null;
            }
        });
    </script>


</body>

</html>
