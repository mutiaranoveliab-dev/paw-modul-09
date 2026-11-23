<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 2 - Mutiara Novelia Budi</title>
    @vite('resources/sass/app.scss')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Profil Saya</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#tentang">Tentang</a>
                <a class="nav-link" href="#skill">Skill</a>
                <a class="nav-link" href="#portofolio">Portofolio</a>
                <a class="nav-link" href="{{ url('/routing') }}">Daftar Routing</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header class="py-5 text-white text-center" style="background: linear-gradient(135deg, #0F2F73 0%, #2563EB 60%, #0EA5E9 100%);">
        <div class="container">
            <h1 class="display-4 fw-bold">Halo, saya Mutiara Novelia Budi</h1>
            <p class="lead mb-1">Mahasiswa S1 Sistem Informasi, Telkom University Surabaya</p>
            <p class="mb-0">NIM 108052500023</p>
        </div>
    </header>

    <!-- Tentang -->
    <section id="tentang" class="py-5">
        <div class="container">
            <h2 class="fw-bold mb-3">Tentang</h2>
            <p class="fs-5">
                Saya tertarik pada analisis bisnis dan strategi digital. Saya suka menghubungkan desain antarmuka dengan alur proses bisnis, dari memetakan kebutuhan sampai menyusun solusi yang bisa dipakai.
            </p>
            <p class="text-muted">
                Saya cepat beradaptasi dan senang mencoba gaya kerja baru untuk meningkatkan keterampilan. Saya nyaman bekerja dalam tim, suka berdiskusi, dan terbiasa bertukar pendapat untuk menemukan cara terbaik menyelesaikan masalah.
            </p>
        </div>
    </section>

    <!-- Skill -->
    <section id="skill" class="py-5 bg-light">
        <div class="container">
            <h2 class="fw-bold mb-4">Skill</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Analisis & Proses Bisnis</h5>
                            <p class="card-text">Business Process Mapping, Requirement Analysis, dan Project Management Tools.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">UI/UX & Desain</h5>
                            <p class="card-text">Figma dan Canva untuk perancangan antarmuka serta kebutuhan visual.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Basis Data & Web</h5>
                            <p class="card-text">SQL dasar, HTML, CSS/Bootstrap, dan dasar Laravel routing & Blade view.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portofolio -->
    <section id="portofolio" class="py-5">
        <div class="container">
            <h2 class="fw-bold mb-4">Portofolio</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Analisis Sistem EAD Hospital</h5>
                            <p class="card-text small">Kebutuhan fungsional dan non-fungsional, use case, dan activity diagram di Visual Paradigm.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Peminjaman Fasilitas Kampus</h5>
                            <p class="card-text small">Studi kasus Universitas Cendekia: kebutuhan sistem, use case, dan tiga activity diagram.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Siklus Akuntansi UMKM</h5>
                            <p class="card-text small">Penyelesaian siklus akuntansi sampai tutup buku pada studi kasus UMKM Hair Oil.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Web Server dan DNS</h5>
                            <p class="card-text small">Website pribadi dengan Nginx dan DNS BIND di Rocky Linux sebagai tugas UTS.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <small>MUTIARA NOVELIA BUDI_108052500023 · Pengembangan Aplikasi Web (Modul 9)</small>
        </div>
    </footer>

    @vite('resources/js/app.js')
</body>
</html>
