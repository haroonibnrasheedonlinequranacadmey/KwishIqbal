<?php
require_once __DIR__.'/includes/config.php';
header('Content-Type: application/xml; charset=UTF-8');
$base = rtrim(SITE_URL, '/');
$paths = ['', 'about.php', 'services.php', 'portfolio.php', 'skills.php', 'process.php', 'pricing.php', 'testimonials.php', 'blog.php', 'contact.php', 'faq.php', 'privacy.php', 'terms.php', 'cookies.php', 'refund-policy.php'];
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($paths as $path) {
  echo '<url><loc>' . htmlspecialchars($base . '/' . $path, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc><changefreq>monthly</changefreq><priority>' . ($path === '' ? '1.0' : '0.6') . '</priority></url>';
}
echo '</urlset>';
