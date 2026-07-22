<?php
require 'config/db.php'; // Sesuaikan jalur jika diperlukan

// Beritahu browser bahwa ini adalah file XML, bukan HTML
header("Content-Type: text/xml;charset=UTF-8");

// Cari URL dasar (Base URL) website Anda
$base_url = "http://" . $_SERVER['HTTP_HOST'] . str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// 1. Tambahkan Halaman Statis
$static_pages = ['index.php', 'about.php', 'privacy.php', 'disclaimer.php'];
foreach ($static_pages as $page) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($base_url . $page) . "</loc>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.8</priority>\n";
    echo "  </url>\n";
}

// 2. Tambahkan Semua Artikel (Posts) secara Dinamis
$stmt = $pdo->query("SELECT id, created_at FROM posts WHERE status = 'published' ORDER BY created_at DESC");
while ($row = $stmt->fetch()) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($base_url . "post.php?id=" . $row['id']) . "</loc>\n";
    // Format W3C Datetime (Diwajibkan oleh Google)
    echo "    <lastmod>" . date('Y-m-d\TH:i:s+00:00', strtotime($row['created_at'])) . "</lastmod>\n";
    echo "    <changefreq>monthly</changefreq>\n";
    echo "    <priority>0.6</priority>\n";
    echo "  </url>\n";
}

// 3. Tambahkan Semua Kategori (Tags) secara Dinamis
$stmtTags = $pdo->query("SELECT slug FROM tags");
while ($tag = $stmtTags->fetch()) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($base_url . "category.php?slug=" . $tag['slug']) . "</loc>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.5</priority>\n";
    echo "  </url>\n";
}

echo '</urlset>';
?>