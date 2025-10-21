<?php
require_once "../config.php";
require_once "../curl_request.php";
include "../partials/header.php";

// Menggunakan endpoint 'everything' untuk mengambil berita global dengan keyword 'world' agar lebih banyak hasil
$apiUrl = "https://newsapi.org/v2/everything?q=world&pageSize=8&apiKey=$apiKey";
// Ambil data dari API
$data = fetchNews($apiUrl);
?>

<div class="container my-5">
    <h2 class="fw-bold text-center mb-4">Pilihan Berita Global Berdasarkan Author & Website</h2>
    <p class="text-center"><strong>Dibuat oleh:</strong> <em>Faizin</em></p>
    <hr>

    <div class="row g-4 justify-content-center">
        <?php if ($data && isset($data['articles']) && count($data['articles']) > 0): ?>
            <?php foreach ($data['articles'] as $news): ?>
                <?php
                    $author = $news['author'] ?? 'Tidak diketahui';
                    $source = $news['source']['name'] ?? 'Tidak diketahui';
                    $image = $news['urlToImage'] ?? 'https://via.placeholder.com/300x200?text=No+Image';
                    $desc = $news['description'] ?? 'Tidak ada deskripsi.';
                    $title = $news['title'] ?? 'Judul tidak tersedia';
                    $url = $news['url'] ?? '#';
                ?>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= $image; ?>" class="card-img-top" alt="Gambar Berita">
                        <div class="card-body">
                            <h6 class="card-title fw-semibold"><?= $title; ?></h6>
                            <p class="mb-1"><strong>Author:</strong> <?= $author; ?></p>
                            <p class="mb-1"><strong>Website:</strong> <?= $source; ?></p>
                            <p class="card-text small text-muted"><?= substr($desc, 0, 100); ?>...</p>
                        </div>
                        <div class="card-footer bg-white text-end">
                            <a href="<?= $url; ?>" class="btn btn-outline-success btn-sm" target="_blank">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-danger text-center">Tidak ada berita ditemukan atau API mengalami masalah.</p>
        <?php endif; ?>
    </div>

    <div class="text-center mt-4">
        <a href="../index.php" class="btn btn-outline-success">← Kembali ke Beranda</a>
    </div>
</div>

<?php include "../partials/footer.php"; ?>
