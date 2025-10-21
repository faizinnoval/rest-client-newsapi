<?php
// Pastikan file config.php sudah ter-include di file utama sebelum memanggil header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsAPI Client - Faizin</title>

    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
        }
        .card {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/rest-client-newsapi-faizin/index.php">📰 NewsAPI Client - Faizin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">

        <!-- Dropdown Category -->
        <li class="nav-item">
          <form action="/rest-client-newsapi-faizin/pages/top_headlines.php" method="GET" class="d-flex align-items-center">
            <select name="category" class="form-select form-select-sm me-2" onchange="this.form.submit()">
              <option value="">(All)</option>
              <option value="general">General</option>
              <option value="business">Business</option>
              <option value="sports">Sports</option>
              <option value="technology">Technology</option>
              <option value="health">Health</option>
              <option value="entertainment">Entertainment</option>
              <option value="science">Science</option>
              <option value="war">War</option>
            </select>
            <input type="hidden" name="country" value="us">
          </form>
        </li>

        <!-- Author & Website -->
         <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="/rest-client-newsapi-faizin/pages/author_website.php">Author & Website</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<div class="container">
