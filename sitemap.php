 <!--==========  IDG - 17.11 / 18.55 - 08 ==========-->
 <!--==========  IDG - 20.11 / 18.49 - 14 ==========-->
<?php
declare(strict_types=1);
header('Content-Type: application/xml; charset=utf-8');
require __DIR__ . '/data/market.php';

$baseUrl = 'https://streetfolio.net';
$today = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= $baseUrl ?>/</loc><lastmod><?= $today ?></lastmod><changefreq>daily</changefreq><priority>1.0</priority></url>
  <url><loc><?= $baseUrl ?>/ipo</loc><lastmod><?= $today ?></lastmod><changefreq>daily</changefreq><priority>0.9</priority></url>
  <url><loc><?= $baseUrl ?>/gmp</loc><lastmod><?= $today ?></lastmod><changefreq>hourly</changefreq><priority>0.9</priority></url>
  <url><loc><?= $baseUrl ?>/allotment</loc><lastmod><?= $today ?></lastmod><changefreq>daily</changefreq><priority>0.8</priority></url>
  <url><loc><?= $baseUrl ?>/news</loc><lastmod><?= $today ?></lastmod><changefreq>weekly</changefreq><priority>0.7</priority></url>
  <url><loc><?= $baseUrl ?>/about</loc><lastmod><?= $today ?></lastmod><changefreq>monthly</changefreq><priority>0.6</priority></url>
  <url><loc><?= $baseUrl ?>/contact</loc><lastmod><?= $today ?></lastmod><changefreq>monthly</changefreq><priority>0.6</priority></url>
  <url><loc><?= $baseUrl ?>/terms</loc><lastmod><?= $today ?></lastmod><changefreq>monthly</changefreq><priority>0.5</priority></url>
  <?php if (!empty($ipos) && is_array($ipos)): ?>
    <?php foreach ($ipos as $ipo): ?>
      <?php if (!empty($ipo['id'])): ?>
  <url>
    <loc><?= $baseUrl ?>/ipo/<?= htmlspecialchars((string)$ipo['id'], ENT_XML1, 'UTF-8') ?></loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq>daily</changefreq>
    <priority>0.8</priority>
  </url>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php endif; ?>
</urlset>