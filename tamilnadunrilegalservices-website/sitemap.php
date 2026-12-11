<?php
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/data.php';
header('Content-Type: application/xml; charset=utf-8');
$urls = ['/', '/services/', '/how-it-works', '/about', '/contact', '/privacy-policy', '/terms-and-conditions', '/disclaimer'];
foreach (array_keys($SERVICES) as $slug) $urls[] = '/services/' . $slug;
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) echo '  <url><loc>' . htmlspecialchars(SITE_URL . $u) . "</loc></url>\n";
echo "</urlset>\n";
