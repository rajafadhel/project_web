<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Remaja Masjid Baiturrahman</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        header{
            background:url('https://images.unsplash.com/photo-1559070162-9d3c1a7ed2d7') center/cover fixed;
            color:white;
        }
        .overlay{
            background:rgba(0,0,0,0.6);
            padding:120px 0;
        }
        footer{
            background:#0a3d62;
            color:white;
            padding:20px 0;
            text-align:center;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#">Remaja Masjid Baiturrahman</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="#home" class="nav-link">Home</a></li>

        <li class="nav-item"><a href="#kegiatan" class="nav-link">Kegiatan</a></li>
         <li class="nav-item"><a href="anggota.php" class="nav-link">Daftar anggota</a></li>
        <li class="nav-item"><a href="login.php" class="nav-link">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<header id="home">
    <div class="overlay text-center">
        <div class="container">
            <h1>Remaja Masjid Baiturrahman</h1>
            <p>Membangun Generasi Muda Islami, Berakhlak, dan Berilmu</p>
        </div>
    </div>
</header>

<section id="about" class="py-5">
    <div class="container">
        <h2 class="text-center mb-3">Tentang Kami</h2>
        <p class="text-center">
            Remaja Masjid Baiturrahman adalah organisasi kepemudaan yang berfokus pada pembinaan akhlak,
            kegiatan keagamaan, sosial, dan pengembangan potensi remaja agar menjadi generasi Islam yang bermanfaat.
        </p>
    </div>
</section>

<section id="kegiatan" class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Kegiatan Rutin</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Pengajian Rutin</h5>
                    <p>Kajian keislaman setiap pekan untuk meningkatkan iman dan pengetahuan agama.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3">
                    <h5>TPA / Mengaji</h5>
                    <p>Membimbing anak-anak untuk belajar membaca Al-Qur'an dan dasar-dasar keislaman.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Kegiatan Sosial</h5>
                    <p>Bakti sosial, santunan, dan kegiatan kemasyarakatan lainnya.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <p>© 2025 Remaja Masjid Baiturrahman</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>