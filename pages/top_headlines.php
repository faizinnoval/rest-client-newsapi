<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../curl_request.php';
include __DIR__ . '/../partials/header.php';

// Ambil kategori & halaman sekarang
$category = isset($_GET['category']) ? $_GET['category'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

// Buat URL API untuk top headlines
$apiUrl = "https://newsapi.org/v2/top-headlines?country={$defaultCountry}&pageSize={$newsPerPage}&page={$page}&apiKey={$apiKey}";

if (!empty($category)) {
    $apiUrl .= "&category=" . urlencode($category);
}

// Ambil data berita dari API
$data = fetchNews($apiUrl);
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4 text-center">
        Top Headlines (<?= strtoupper($defaultCountry); ?>)
        <?= !empty($category) ? " - " . ucfirst($category) : ''; ?>
    </h2>

    <div class="row g-4 justify-content-center">
        <?php if ($data && isset($data['articles']) && count($data['articles']) > 0): ?>
            <?php foreach ($data['articles'] as $article): ?>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= $article['urlToImage'] ?? 'https://via.placeholder.com/300x200?text=No+Image'; ?>" class="card-img-top" alt="News Image">
                        <div class="card-body">
                            <h6 class="card-title fw-semibold">
                                <?= $article['title'] ?? 'No Title Available'; ?>
                            </h6>
                            <p class="card-text small text-muted">
                                <?= substr($article['description'] ?? 'No description available.', 0, 100); ?>...
                            </p>
                        </div>
                        <div class="card-footer bg-white text-end">
                            <a href="<?= $article['url']; ?>" class="btn btn-outline-success btn-sm" target="_blank">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-danger text-center">Tidak ada berita ditemukan atau API mengalami masalah.</p>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="?category=<?= $category; ?>&page=<?= max(1, $page - 1); ?>" class="btn btn-success <?= $page <= 1 ? 'disabled' : ''; ?>">Previous</a>
        <span class="fw-semibold">Page: <?= $page; ?></span>
        <a href="?category=<?= $category; ?>&page=<?= $page + 1; ?>" class="btn btn-success">Next</a>
    </div>

    <div class="text-center mt-4">
        <a href="../index.php" class="btn btn-outline-success">← Kembali ke Beranda</a>
    </div>
</div>

<?php include "../partials/footer.php"; ?>
