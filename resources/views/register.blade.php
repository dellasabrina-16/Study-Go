<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Register</title>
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
                                <a href="" class="logo d-flex align-items-center w-auto">
                                    <img src="Template/assets/img/logo.png" alt="">
                                    <span class="d-none d-lg-block">StudyGo</span>
                                </a>
                            </div><!-- End Logo -->

                            <div class="card mb-3">

                                <div class="card-body">

                                    <div class="pt-4 pb-2">
                                        <h5 class="card-title text-center pb-0 fs-4">Buat Akun</h5>
                                        <p class="text-center small">Masukkan detail pribadi Anda untuk membuat akun</p>
                                    </div>

                                    <form class="row g-3 needs-validation" novalidate id="formRegister"
                                        action="{{ url('/register') }}" method="POST">
                                        @csrf

                                        <div class="col-12">
                                            <label for="yourName" class="form-label">Nama</label>
                                            <input type="text" name="nama" class="form-control" id="nama"
                                                required>
                                            <div class="invalid-feedback">Silakan masukkan nama Anda!</div>
                                        </div>

                                        <div class="col-12">
                                            <label for="yourName" class="form-label">Nis</label>
                                            <input type="text" name="nis" class="form-control" id="nis"
                                                required>
                                            <div class="invalid-feedback">Silakan masukkan nis Anda!</div>
                                        </div>


                                        <div class="col-12">
                                            <label for="jk" class="form-label">Jenis Kelamin</label>
                                            <div class="row">
                                                <div class="col">
                                                    <input class="form-check-input" type="radio" name="jk"
                                                        id="jk_l" value="Laki-laki">
                                                    <label class="form-check-label" for="jk_l">
                                                        Laki-laki
                                                    </label>
                                                </div>
                                                <div class="col">
                                                    <input class="form-check-input" type="radio" name="jk"
                                                        id="jk_p" value="Perempuan" checked>
                                                    <label class="form-check-label" for="jk_p">
                                                        Perempuan
                                                    </label>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-12">
                                            <label for="yourEmail" class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" id="email"
                                                required>
                                            <div class="invalid-feedback">Silakan masukkan alamat Email yang valid!
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label for="Jurusan" class="form-label">Jurusan</label>
                                            <select name="jurusan" id="jurusan" class="form-control" required>
                                                <option selected disabled>Pilih Jurusan</option>
                                                @foreach ($jurusan as $j)
                                                    <option value="{{ $j->nama_jurusan }}">
                                                        {{ $j->nama_jurusan }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Silakan pilih Jurusan yang valid!</div>
                                        </div>


                                        <div class="col-12">
                                            <label for="yourPassword" class="form-label">Password</label>
                                            <input type="password" name="password" class="form-control"
                                                id="yourPassword" required>
                                            <div class="invalid-feedback">Silakan masukkan kata sandi Anda!</div>
                                        </div>

                                        <div class="col-12">
                                            <button class="btn btn-primary w-100" type="submit">Buat Akun</button>
                                        </div>
                                        <div class="col-12">
                                            <p class="small mb-0">Sudah punya akun? <a href="/login">Masuk</a></p>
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

    <!-- Tambahkan SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('formRegister').addEventListener('submit', function(e) {
            const nama = document.querySelector('[name="nama"]').value.trim();
            const jurusan = document.querySelector('[name="jurusan"]').value;
            const email = document.querySelector('[name="email"]').value.trim();
            const password = document.querySelector('[name="password"]').value.trim();

            if (!nama || !jurusan || !email || !password) {
                e.preventDefault(); // mencegah form dikirim
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap!',
                    text: 'Silakan isi semua kolom sebelum mendaftar.',
                    confirmButtonColor: '#3F72AF'
                });
            }
        });
    </script>


</body>

</html>
