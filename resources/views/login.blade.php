<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Login</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="Template/assets/img/favicon.png" rel="icon">
    <link href="Template/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="Template/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="Template/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="Template/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="Template/assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="Template/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="Template/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="Template/assets/vendor/simple-datatables/style.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="Template/assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.21.2/dist/sweetalert2.min.css">

    <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <main>
        <div class="container">

            <section
                class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                            <div class="d-flex justify-content-center py-4">
                                <a href="index.html" class="logo d-flex align-items-center w-auto">
                                    <img src="Template/assets/img/logo.png" alt="">
                                    <span class="d-none d-lg-block">StudyGo</span>
                                </a>
                            </div><!-- End Logo -->

                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Masuk ke Akun Anda</h5>
                                        <p class="text-center small">Masukkan email dan kata sandi Anda untuk masuk</p>
                                    </div>

                                    <form class="row g-3 needs-validation" novalidate id="loginForm">
                                        {{-- action="{{ url('/login') }}" method="POST"> --}}
                                        @csrf

                                        <div class="col-12">
                                            <label for="yourEmail" class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" id="email"
                                                required>
                                            <div class="invalid-feedback">Silakan masukkan alamat Email yang valid!
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label for="yourPassword" class="form-label">Password</label>
                                            <input type="password" name="password" class="form-control"
                                                id="yourPassword" required>
                                            <div class="invalid-feedback">Silakan masukkan kata sandi Anda!</div>
                                        </div>

                                        <div class="col-12">
                                            <button class="btn btn-primary w-100" type="submit">Login</button>
                                        </div>
                                        <div class="col-12">
                                            <p class="small mb-0">Tidak punya akun? <a href="/register">Buat Akun</a>
                                            </p>
                                        </div>
                                    </form>

                                </div>
                            </div>

                            <div class="credits small mt-3">
                                &copy; 2D (Della & Disya) 2025 - Tugas Akhir Kelas XI.
                            </div>

                        </div>
                    </div>
                </div>

            </section>

        </div>
    </main><!-- End #main -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="Template/assets/vendor/apexcharts/apexcharts.min.js"></script>
    <script src="Template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="Template/assets/vendor/chart.js/chart.umd.js"></script>
    <script src="Template/assets/vendor/echarts/echarts.min.js"></script>
    <script src="Template/assets/vendor/quill/quill.js"></script>
    <script src="Template/assets/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="Template/assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="Template/assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="Template/assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.21.2/dist/sweetalert2.all.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const email = form.querySelector('input[name="email"]').value.trim();
                const password = form.querySelector('input[name="password"]').value.trim();

                if (!email || !password) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops!',
                        text: 'Semua kolom wajib diisi!',
                        confirmButtonColor: '#3F72AF'
                    });
                    return;
                }

                fetch('/login', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            email,
                            password
                        })
                    })
                    .then(async response => {
                        if (response.ok) {
                            const data = await response.json();
                            Swal.fire({
                                icon: 'success',
                                title: 'Login Berhasil!',
                                text: 'Selamat datang kembali!',
                                confirmButtonColor: '#3F72AF',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = data.redirect || '/dashboard';
                            });
                        } else {
                            const error = await response.json();
                            throw new Error(error.message || 'Login gagal');
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Login Gagal',
                            text: error.message,
                            confirmButtonColor: '#3F72AF'
                        });
                    });
            });
        });
    </script>



    {{-- @if (session('loginError'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '{{ session('loginError') }}',
                confirmButtonColor: '#3F72AF'
            });
        </script>
    @endif --}}

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3F72AF',
                timer: 1500,
                showConfirmButton: false
            });
        </script>
    @endif
</body>

</html>
