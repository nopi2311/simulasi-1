 <!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Smkn 4 tasikmalaya </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

 <?php include 'navbar.php'; ?>

 
 <!--  SECTION BERITA -->
    <div class="container py-5">
        <!-- Judul -->
        <div class="mb-4">
            <h2 class="berita-title">Berita <span>Terbaru</span></h2>
            <p>Berita terbaru, cerita inspiratif dan informasi terkini seputar kegiatan sekolah kami.</p>
        </div>

        <div class="row g-4">
            <!-- Berita 1 -->
            <div class="col-md-6">
                <div class="card h-100 shadow-sm rounded-4">
                    <img src="galeri/beritaa 1.jpg" class="card-img-top" alt="Berita 1">
                    <div class="card-body">
                        <p class="card-text-date mb-1">Senin, 07 Oktober 2024</p>
                        <h5 class="card-title">Kapolsek Cibeureum AKP Nurrozi memberikan penyuluhan...</h5>
                        <a href="https://newstasikmalaya.com/tag/smkn-4-kota-tasikmalaya" class="btn-baca">Baca Selengkapnya →</a>
                    </div>
                </div>
            </div>

            <!-- Berita 2 -->
            <div class="col-md-6">
                <div class="card h-100 shadow-sm rounded-4">
                    <img src="galeri/berita.JPG" class="card-img-top" alt="Berita 2">
                    <div class="card-body">
                        <p class="card-text-date mb-1">Juni 26, 2025</p>
                        <h5 class="card-title">Talkshow with U.S. Interns English Club SMKN 4 Tasikmalaya 2025</h5>
                        <a href="" class="btn-baca">Baca Selengkapnya →</a>
                    </div>
                </div>
            </div>

            <!-- Berita 3 -->
            <div class="col-md-6">
                <div class="card h-100 shadow-sm rounded-4">
                    <img src="galeri/berita 2.webp" class="card-img-top" alt="Berita 3">
                    <div class="card-body">
                        <p class="card-text-date mb-1">Senin, 20 Mei 2024</p>
                        <h5 class="card-title">Honda Resmikan Safety Riding Lab di SMKN 4 Tasikmalaya, Ciptakan Bibit Keselamatan di Jawa Barat</h5>
                        <a href="https://www.pikiran-rakyat.com/otomotif/pr-018109177/honda-resmikan-safety-riding-lab-di-smkn-4-tasikmalaya-ciptakan-bibit-keselamatan-pada-gen-z?page=all" class="btn-baca">Baca Selengkapnya →</a>
                    </div>
                </div>
            </div>

            <!-- Berita 4 -->
            <div class="col-md-6">
                <div class="card h-100 shadow-sm rounded-4">
                    <img src="galeri/hut ri 3.JPG" class="card-img-top" alt="Berita 4">
                    <div class="card-body">
                        <p class="card-text-date mb-1">Agustus 15, 2025</p>
                        <h5 class="card-title">Jalan sehat HUT RI-80</h5>
                        <a href="" class="btn-baca">Baca Selengkapnya →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--TUTUP BERITA -->

    <?php include 'footer.php' ;?>

</body>
</html>