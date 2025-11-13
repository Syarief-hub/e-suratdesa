<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="../assets/img/mini-logo.png">
    <title>Tentang e-SuratDesa</title>
    <link rel="stylesheet" href="../assets/fontawesome-5.10.2/css/all.css">
    <link rel="stylesheet" href="../assets/bootstrap-4.3.1/dist/css/bootstrap.min.css">
    <style type="text/css">
        .feature-icon {
            font-size: 2.5rem;
            color: #17a2b8;
            margin-bottom: 1rem;
        }
        .feature-card {
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-light">
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-info">
            <a class="navbar-brand ml-4 mt-1" href="../"><img src="../assets/img/e-SuratDesa.png" alt="Logo e-SuratDesa"></a>
            <button class="navbar-toggler mr-4 mt-3" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <ul class="navbar-nav ml-auto mt-lg-3 mr-5 position-relative text-right">
                    <li class="nav-item">
                        <a class="nav-link" href="../">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../surat">BUAT SURAT</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="#"><i class="fas fa-info-circle"></i>&nbsp;TENTANG <b>e-SuratDesa</b></a>
                    </li>
                    <li class="nav-item active ml-5">
                        <?php
                            session_start();

                            if(empty($_SESSION['username'])){
                                echo '<a class="btn btn-light text-info" href="../login/"><i class="fas fa-sign-in-alt"></i>&nbsp;LOGIN</a>';
                            }else if(isset($_SESSION['lvl'])){
                                echo '<a class="btn btn-transparent text-light" href="../admin/"><i class="fa fa-user-cog"></i> '; echo $_SESSION['lvl']; echo '</a>';
                                echo '<a class="btn btn-transparent text-light" href="../login/logout.php"><i class="fas fa-power-off"></i></a>';
                            }
                        ?>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
    
    <div class="container-fluid">
        <div class="container shadow p-3 mb-5 mt-lg-5 bg-white rounded">
            <div style="padding-top:30px; padding-bottom:60px;">
                <div class="card-body">
                    <h1 class="display-4 text-center mb-5"><i class="fas fa-info-circle text-info"></i> Tentang e-SuratDesa</h1>
                    
                    <div class="row mb-5">
                        <div class="col-md-12">
                            <h2 class="text-info">Apa itu e-SuratDesa?</h2>
                            <hr>
                            <p class="lead">
                                e-SuratDesa adalah aplikasi web open source yang dirancang untuk mempermudah pelayanan administrasi surat di tingkat desa. Aplikasi ini membantu pemerintah desa dalam mengelola pembuatan, pencatatan, dan pengarsipan surat secara digital.
                            </p>
                            <p>
                                Dengan e-SuratDesa, proses pembuatan surat seperti surat keterangan, surat pengantar, dan dokumen administrasi lainnya menjadi lebih efisien, terstruktur, dan dapat diakses secara online oleh warga desa.
                            </p>
                        </div>
                    </div>
                    
                    <div class="row mb-5">
                        <div class="col-md-12">
                            <h2 class="text-info">Fitur Utama</h2>
                            <hr>
                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100 feature-card border-0 shadow-sm">
                                        <div class="card-body text-center">
                                            <div class="feature-icon">
                                                <i class="fas fa-file-alt"></i>
                                            </div>
                                            <h5 class="card-title">Template Surat</h5>
                                            <p class="card-text">Berbagai template surat desa yang siap digunakan dengan format standar.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100 feature-card border-0 shadow-sm">
                                        <div class="card-body text-center">
                                            <div class="feature-icon">
                                                <i class="fas fa-database"></i>
                                            </div>
                                            <h5 class="card-title">Arsip Digital</h5>
                                            <p class="card-text">Penyimpanan dan pengarsipan surat secara digital yang mudah dicari dan dikelola.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100 feature-card border-0 shadow-sm">
                                        <div class="card-body text-center">
                                            <div class="feature-icon">
                                                <i class="fas fa-user-friends"></i>
                                            </div>
                                            <h5 class="card-title">Akses Multi-Level</h5>
                                            <p class="card-text">Sistem akses bertingkat untuk admin, operator, dan warga desa.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-5">
                        <div class="col-md-12">
                            <h2 class="text-info">Sifat Open Source</h2>
                            <hr>
                            <p>
                                e-SuratDesa dikembangkan sebagai proyek open source yang berarti kode sumbernya tersedia untuk umum dan dapat dikembangkan bersama oleh komunitas. Kami mengundang developer, pemerintah desa, dan pihak terkait untuk berkontribusi dalam pengembangan aplikasi ini.
                            </p>
                            <div class="alert alert-info">
                                <h5><i class="fas fa-code-branch"></i> Kontribusi</h5>
                                <p class="mb-0">Ingin berkontribusi pada pengembangan e-SuratDesa? Kunjungi repositori GitHub kami untuk informasi lebih lanjut.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <h2 class="text-info">Hak Cipta dan Lisensi</h2>
                            <hr>
                            <p>
                                e-SuratDesa dilisensikan di bawah lisensi open source yang memungkinkan penggunaan, modifikasi, dan distribusi dengan ketentuan tertentu. Silakan merujuk ke file LICENSE dalam repositori proyek untuk informasi detail tentang ketentuan penggunaan.
                            </p>
                            <p class="text-muted">
                                © e-SuratDesa 2019. Aplikasi open source untuk kemajuan administrasi desa.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="footer bg-dark text-center py-3">
        <span class="text-light"><strong>Copyright &copy; 2025 <a href="../" class="text-decoration-none text-white">e-SuratDesa</a>.</strong> Aplikasi open source untuk desa.</span>
    </footer>

    <script src="../assets/bootstrap-4.3.1/dist/js/bootstrap.min.js"></script>
</body>
</html>