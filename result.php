<?php
include 'config.php';
include 'curl_request.php';

$country = $_GET['country'] ?? 'id';
$keyword = $_GET['keyword'] ?? '';

$params = ['country' => $country];
if (!empty($keyword)) $params['q'] = $keyword;

$data = getNewsFromAPI('top-headlines', $params);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Berita</title>
</head>
<body>
    <h2>Hasil Berita</h2>
    <?php
    if ($data && $data['status'] == 'ok' && count($data['articles']) > 0) {
        foreach ($data['articles'] as $news) {
            echo "<h3>{$news['title']}</h3>";
            echo "<p><b>Sumber:</b> {$news['source']['name']}</p>";
            echo "<p>{$news['description']}</p>";
            echo "<a href='{$news['url']}' target='_blank'>Baca Selengkapnya</a>";
            echo "<hr>";
        }
    } else {
        echo "<p>Tidak ada berita ditemukan.</p>";
    }
    ?>
    <br><a href="index.php">← Kembali</a>
</body>
</html>
