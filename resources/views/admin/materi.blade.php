<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Materi</title>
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

        .border-navy {
            border: 1px solid #012970;
        }

        .hover-navy:hover {
            color: #012970;
        }

        .border-danger {
            border: 1px solid red;
        }

        .hover-danger:hover {
            color: red;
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

        .hover-button-navy:hover {
            background-color: #012970 !important;
            color: white !important;
        }

        .hover-button-red:hover {
            background-color: red !important;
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

                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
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
                            <a class="dropdown-item d-flex align-items-center" href="/admin/profil">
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
                <a class="nav-link collapsed" href="/admin/dashboard">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li><!-- End Dashboard Nav -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="/admin/siswa">
                    <i class="bi bi-person-lines-fill"></i>
                    <span>Siswa</span>
                </a>
            </li><!-- End Siswa Nav -->

            <li class="nav-item">
                <a class="nav-link" href="/admin/modul">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>Modul</span>
                </a>
            </li><!-- End Modul Nav -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="/admin/penilaian">
                    <i class="bi bi-list-check"></i>
                    <span>Rekap Tugas</span>
                </a>
            </li><!-- End Rekap Tugas Nav -->

            <li class="nav-item">
                <a class="nav-link collapsed" href="/admin/jurusan">
                    <i class="bi bi-card-list"></i>
                    <span>Jurusan</span>
                </a>
            </li><!-- End Daftar Jurusan Nav -->

            <li class="nav-heading">Pages</li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="/admin/profil">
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

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">{{ $modul->judul_modul }}</h5>
                                <div class="float-end mt-3">
                                    <button type="button"
                                        class="text-navy bg-transparent border-navy hover-button-navy rounded-2 py-1 px-2"
                                        data-bs-toggle="modal" data-bs-target="#editModulModal">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button"
                                        class="text-danger bg-transparent border-danger hover-button-danger rounded-2 py-1 px-2"
                                        onclick="confirmDelete({{ $modul->id }})" title="Hapus Modul">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-form-{{ $modul->id }}"
                                    action="{{ route('admin.modul.destroy', $modul->id) }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card-title text-18">Materi</div>

                                    @forelse($modul->materi as $materi)
                                        <div
                                            class="bg-light-blue rounded-2 text-navy p-2 mt-2 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center col-md-7">
                                                <i class="bi bi-play-circle me-2 fs-5"></i>
                                                <span class="text-primary">{{ $materi->judul_materi }}</span>
                                            </div>
                                            <div class="col-md-5 d-flex justify-content-end align-items-center">
                                                <!-- Tombol Edit -->
                                                <button type="button" class="btn btn-sm btn-outline-primary me-2"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editMateriModal{{ $materi->id }}" title="Edit Materi">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>

                                                <!-- Tombol Hapus -->
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    onclick="confirmDeleteMateri({{ $materi->id }})" title="Hapus Materi">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>


                                        <!-- Modal Edit Materi -->
                                        <div class="modal fade" id="editMateriModal{{ $materi->id }}" tabindex="-1"
                                            aria-labelledby="editMateriModalLabel{{ $materi->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('admin.materi.materi_update', $materi->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header position-relative">
                                                            <div class="w-100 text-center">
                                                                <div class="text-30 text-navy">Edit Materi</div>
                                                            </div>
                                                            <!-- Tombol Close di pojok kanan -->
                                                            <button type="button"
                                                                class="btn-close position-absolute end-0 top-0 m-3"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!-- Judul Materi -->
                                                            <div class="mb-3">
                                                                <label for="judul_materi_{{ $materi->id }}"
                                                                    class="form-label">Judul
                                                                    Materi</label>
                                                                <input type="text" class="form-control"
                                                                    id="judul_materi_{{ $materi->id }}" name="judul_materi"
                                                                    value="{{ $materi->judul_materi }}" required>
                                                            </div>

                                                            <!-- URL Video Youtube -->
                                                            <div class="mb-3">
                                                                <label for="url_video_youtube_{{ $materi->id }}"
                                                                    class="form-label">URL
                                                                    Video Youtube</label>
                                                                <input type="url" class="form-control"
                                                                    id="url_video_youtube_{{ $materi->id }}"
                                                                    name="url_video_youtube"
                                                                    value="{{ $materi->url_video_youtube }}"
                                                                    placeholder="https://youtube.com/..." required>
                                                            </div>

                                                            <!-- Durasi Materi -->
                                                            <div class="mb-3">
                                                                <label for="durasi_materi_{{ $materi->id }}"
                                                                    class="form-label">Durasi
                                                                    Materi (menit)</label>
                                                                <input type="number" class="form-control"
                                                                    id="durasi_materi_{{ $materi->id }}"
                                                                    name="durasi_materi"
                                                                    value="{{ $materi->durasi_materi }}" min="
                                                                                                                    1"
                                                                    required>
                                                            </div>

                                                            <!-- Deskripsi Singkat -->
                                                            <div class="mb-3">
                                                                <label for="deskripsi_singkat_{{ $materi->id }}"
                                                                    class="form-label">Deskripsi
                                                                    Singkat</label>
                                                                <textarea class="form-control"
                                                                    id="deskripsi_singkat_{{ $materi->id }}"
                                                                    name="deskripsi_singkat" rows="3"
                                                                    required>{{ $materi->deskripsi_singkat }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit"
                                                                class="d-inline-flex bg-white border-navy rounded-2 hover-button-navy text-navy px-3 py-1">Simpan
                                                                Perubahan</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!-- Form Delete Materi (disembunyikan) -->
                                        <form id="delete-form-materi-{{ $materi->id }}"
                                            action="{{ route('admin.materi.destroy', $materi->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @empty
                                        <div class="text-muted">Belum ada materi</div>
                                    @endforelse

                                    <div class="text-center">
                                        <button onclick="showForm('materi')"
                                            class="mt-3 py-1 px-2 text-navy bg-white border-navy hover-button-navy rounded-2 text-18">
                                            Tambah Materi +
                                        </button>
                                    </div>

                                    <div class="card-title">Tugas Praktik</div>

                                    @forelse($modul->tugas as $tugas)
                                        <div class="bg-light-blue rounded-2 text-danger p-2 mt-2 align-items-center">
                                            <div class="row">
                                                <div class="col-md-7">
                                                    <div class="row">
                                                        <div class="col-md-2 my-auto"><i
                                                                class="bi bi-clipboard2-check me-2"></i></div>
                                                        <div class="col-md-10"><span
                                                                class="text-primary">{{ $tugas->judul_tugas }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-5 my-auto">
                                                    <!-- Tombol Edit -->
                                                    <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editTugasModal{{ $tugas->id }}" title="Edit Tugas">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>

                                                    <!-- Tombol Hapus -->
                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                        onclick="confirmDeleteTugas({{ $tugas->id }})" title="Hapus Tugas">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="row">

                                            </div>
                                        </div>


                                        <!-- Modal Edit Tugas -->
                                        <div class="modal fade" id="editTugasModal{{ $tugas->id }}" tabindex="-1"
                                            aria-labelledby="editTugasModalLabel{{ $tugas->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('admin.tugas.update', $tugas->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header position-relative">
                                                            <div class="w-100 text-center">
                                                                <div class="text-30 text-navy">Edit Tugas</div>
                                                            </div>
                                                            <!-- Tombol Close di pojok kanan -->
                                                            <button type="button"
                                                                class="btn-close position-absolute end-0 top-0 m-3"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <!-- Judul Tugas -->
                                                            <div class="mb-3">
                                                                <label for="judul_tugas_{{ $tugas->id }}"
                                                                    class="form-label">Judul
                                                                    Tugas</label>
                                                                <input type="text" class="form-control"
                                                                    id="judul_tugas_{{ $tugas->id }}" name="judul_tugas"
                                                                    value="{{ $tugas->judul_tugas }}" required>
                                                            </div>
                                                            <!-- Deskripsi Tugas -->
                                                            <div class="mb-3">
                                                                <label for="deskripsi_tugas_{{ $tugas->id }}"
                                                                    class="form-label">Deskripsi Tugas</label>
                                                                <textarea class="form-control"
                                                                    id="deskripsi_tugas_{{ $tugas->id }}"
                                                                    name="deskripsi_tugas" rows="3"
                                                                    required>{{ $tugas->deskripsi_tugas }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit"
                                                                class="d-inline-flex bg-white border-navy rounded-2 hover-button-navy text-navy px-3 py-1">Simpan
                                                                Perubahan</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!-- Form Delete tugas (disembunyikan) -->
                                        <form id="delete-form-tugas-{{ $tugas->id }}"
                                            action="{{ route('admin.tugas.destroy', $tugas->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @empty
                                        <div class="text-muted">Belum ada tugas</div>
                                    @endforelse

                                    <div class="text-center">
                                        <button onclick="showForm('tugas')"
                                            class="mt-3 py-1 px-2 text-navy bg-white border-navy hover-button-navy rounded-2 text-18">
                                            Tambah Tugas +
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="card rounded-2 shadow bg-white px-3">
                                        <!-- FORM MATERI -->
                                        <form id="form-materi" action="{{ route('admin.materi.store', $modul->id) }}"
                                            method="POST">
                                            @csrf
                                            <div class="card-title">Tambah Materi
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="judulMateri"
                                                    name="judul_materi" placeholder="Judul Materi" required>
                                                <label for="judulMateri">Judul Materi</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="youtubeUrl"
                                                    name="url_video_youtube" placeholder="Youtube URL">
                                                <label for="youtubeUrl">Youtube video URL</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input type="number" class="form-control" id="durasiMateri"
                                                    name="durasi_materi" placeholder="Durasi">
                                                <label for="durasiMateri">Durasi Materi (Menit)</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <textarea class="form-control" id="deskripsiSingkat"
                                                    name="deskripsi_singkat" placeholder="Deskripsi"
                                                    style="height: 100px;"></textarea>
                                                <label for="deskripsiSingkat">Deskripsi Materi</label>
                                            </div>

                                            <div class="text-end">
                                                <button type="submit"
                                                    class="py-1 px-2 text-navy bg-white border-navy hover-button-navy rounded-2 mb-3">Simpan</button>
                                            </div>
                                        </form>

                                        <!-- FORM TUGAS -->
                                        <form id="form-tugas" action="{{ route('admin.tugas.store', $modul->id) }}"
                                            method="POST" style="display: none;">
                                            @csrf
                                            <div class="card-title">Tambah Tugas
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="judulTugas"
                                                    name="judul_tugas" placeholder="Judul Tugas">
                                                <label for="judulTugas">Judul Tugas</label>
                                            </div>

                                            <div class="form-floating mb-3">
                                                <textarea class="form-control" id="deskripsiTugas"
                                                    name="deskripsi_tugas" placeholder="Deskripsi Tugas"
                                                    style="height: 100px;"></textarea>
                                                <label for="deskripsiTugas">Konten Tugas</label>
                                            </div>

                                            <div class="text-end">
                                                <button type="submit"
                                                    class="d-inline-flex bg-white border-navy rounded-2 hover-button-navy text-navy px-3 py-1 mb-3">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Modal Edit Modul -->
        <div class="modal fade" id="editModulModal" tabindex="-1" aria-labelledby="editModulModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.modul.update', $modul->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header position-relative">
                            <div class="w-100 text-center">
                                <div class="text-30 text-navy">Edit Modul</div>
                            </div>
                            <!-- Tombol Close di pojok kanan -->
                            <button type="button" class="btn-close position-absolute end-0 top-0 m-3"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Judul Modul -->
                            <div class="row mb-3 align-items-center">
                                <div class="col-md-4">Judul Modul</div>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" name="judul_modul"
                                        value="{{ $modul->judul_modul }}">
                                </div>
                            </div>

                            <!-- Jurusan -->
                            <div class="row mb-3 align-items-center">
                                <div class="col-md-4">Jurusan</div>
                                <div class="col-md-8">
                                    <select class="form-select" name="jurusan">
                                        <option disabled>Pilih Jurusan</option>
                                        @foreach ($jurusan as $item)
                                            <option value="{{ $item->nama_jurusan }}" {{ $item->nama_jurusan == $user->jurusan ? 'selected' : '' }}>
                                                {{ $item->nama_jurusan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Level -->
                            <div class="row mb-3 align-items-center">
                                <div class="col-md-4">Level</div>
                                <div class="col-md-8">
                                    <select class="form-select" name="level">
                                        <option disabled>Pilih Level</option>
                                        <option value="Dasar" {{ $modul->level == 'Dasar' ? 'selected' : '' }}>Dasar
                                        </option>
                                        <option value="Menengah" {{ $modul->level == 'Menengah' ? 'selected' : '' }}>
                                            Menengah</option>
                                        <option value="Lanjut" {{ $modul->level == 'Lanjut' ? 'selected' : '' }}>
                                            Lanjut
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Deskripsi Modul -->
                            <div class="row mb-3 align-items-center">
                                <div class="col-md-4">Deskripsi Modul</div>
                                <div class="col-md-8">
                                    <textarea class="form-control" rows="3"
                                        name="deskripsi_modul">{{ $modul->deskripsi_modul }}</textarea>
                                </div>
                            </div>

                            <!-- Deadline -->
                            <div class="row mb-3 align-items-center">
                                <div class="col-md-4">Deadline</div>
                                <div class="col-md-8">
                                    <input class="form-control" type="date" name="deadline"
                                        value="{{ $modul->deadline }}">
                                </div>
                            </div>

                            <!-- Gambar -->
                            <div class="row mb-3 align-items-center">
                                <div class="col-md-4">Gambar</div>
                                <div class="col-md-8">
                                    <input class="form-control" type="file" name="gambar" accept="image/*">
                                    @if ($modul->gambar)
                                        <small class="text-muted">Gambar saat ini: {{ $modul->gambar }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit"
                                class="d-inline-flex bg-white border-navy hover-button-navy rounded-2 text-navy px-3 py-1">Simpan
                                Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.21.2/dist/sweetalert2.all.min.js"></script>

    <script>
        function confirmDeleteMateri(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus materi ini?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-materi-' + id).submit();
                }
            })
        }

        function confirmDeleteTugas(id) {
            const form = document.getElementById('delete-form-tugas-' + id);
            console.log("Form yang dicari:", 'delete-form-tugas-' + id, "Hasil:", form);

            Swal.fire({
                title: 'Yakin ingin menghapus tugas ini?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed && form) {
                    form.submit();
                } else {
                    console.error("Form tidak ditemukan!");
                }
            });
        }

        function showForm(type) {
            document.getElementById('form-materi').style.display = type === 'materi' ? 'block' : 'none';
            document.getElementById('form-tugas').style.display = type === 'tugas' ? 'block' : 'none';
        }
    </script>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data modul yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form delete
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>




    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: '{{ $errors->first() }}',
                showConfirmButton: true,
            });
        </script>
    @endif

</body>

</html>
