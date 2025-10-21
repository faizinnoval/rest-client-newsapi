<?php 
require_once "config.php";
require_once "curl_request.php";
include "partials/header.php";
?>

<div class="container mt-5">
    <div class="text-center">
        <h1 class="fw-bold">REST Client NewsAPI</h1>
        <p class="text-muted">Dibuat oleh: <strong>Faizin</strong></p>
    </div>

    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Country (US)</h5>
                    <form action="pages/top_headlines.php" method="GET" class="d-flex gap-2">
                        <select name="category" class="form-select">
                            <option value="">All</option>
                            <option value="business">Business</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="general">General</option>
                            <option value="health">Health</option>
                            <option value="science">Science</option>
                            <option value="sports">Sports</option>
                            <option value="technology">Technology</option>
                        </select>
                        <button type="submit" class="btn btn-success">Tampilkan</button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="pages/author_website.php" class="btn btn-outline-secondary">Cari Berdasarkan Author atau Website</a>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
