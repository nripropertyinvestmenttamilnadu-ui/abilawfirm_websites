<?php
require_once __DIR__ . '/config.php';

/** <head> for civil.abilawfirm.in pages. Tracking snippets are the same as the previous page. */
function page_head($title, $desc, $canonicalPath, $noindex = false, $schema = [], $css = 'civil.css') { ?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php if (IS_LIVE): ?>
<!-- Google Tag Manager (conversion tracking) -->
<script async src="https://www.googletagmanager.com/gtm.js?id=<?= GTM_ID ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
<?php endif; ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if ($noindex || !IS_LIVE): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<link rel="canonical" href="<?= SITE_URL . $canonicalPath ?>">
<meta name="theme-color" content="#000000">
<link rel="icon" href="https://landing.abilawfirm.in/images/logo.avif">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php if (IS_LIVE): ?>

<!-- Google tag (gtag.js) - same as divorce landing page -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= GA4_ID ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= GA4_ID ?>');
  gtag('config', '<?= ADS_ID ?>');
</script>
<?php endif; ?>
<?php foreach ($schema as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endforeach; ?>
<style>
<?php readfile(__DIR__ . '/' . $css); ?>
</style>
</head>
<?php }

/** Settings for the page script (assets/civil.js) */
function site_script() { ?>
<script>window.SITE = { live: <?= IS_LIVE ? 'true' : 'false' ?>, base: "<?= e(BASE) ?>", convCall: "<?= CONV_CALL ?>", convWa: "<?= CONV_WHATSAPP ?>", phone: "<?= PHONE_SHOW ?>" };</script>
<script src="<?= BASE ?>/assets/civil.js?v=<?= filemtime(__DIR__ . '/../assets/civil.js') ?>" defer></script>
<?php }
