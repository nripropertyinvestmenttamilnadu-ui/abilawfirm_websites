<?php
/** Shared layout and components. Every page: require __DIR__ . '/inc/layout.php'; */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';

$FAQ_SCHEMA = [];

function org_schema() {
    return ['@context' => 'https://schema.org', '@type' => 'LegalService', '@id' => SITE_URL . '/#firm',
      'name' => BRAND, 'url' => SITE_URL . '/', 'telephone' => PHONE, 'email' => EMAIL,
      'logo' => SITE_URL . '/assets/img/nri-logo.png', 'image' => SITE_URL . '/assets/img/founder.jpg',
      'description' => 'Legal services for NRIs and Indians abroad with property, family, inheritance and court matters in Tamil Nadu.',
      'address' => ['@type' => 'PostalAddress', 'streetAddress' => '105/51 Rahman Manzil, 1st Floor, Armenian Street, George Town',
                    'addressLocality' => 'Chennai', 'addressRegion' => 'Tamil Nadu', 'postalCode' => '600001', 'addressCountry' => 'IN'],
      'geo' => ['@type' => 'GeoCoordinates', 'latitude' => GEO_LAT, 'longitude' => GEO_LNG],
      'areaServed' => ['Tamil Nadu', 'Worldwide'],
      'openingHours' => 'Mo-Sa 09:00-20:00',
      'founder' => ['@type' => 'Person', 'name' => FOUNDER, 'jobTitle' => 'Advocate, Founder']];
}

function author_schema() {
    return ['@type' => 'Person', 'name' => FOUNDER, 'jobTitle' => 'Advocate, Founder', 'worksFor' => ['@id' => SITE_URL . '/#firm'], 'url' => SITE_URL . '/about'];
}

/** $nav: services|how|about|contact|home */
function page_header($title, $desc, $path, $noindex = false, array $schema = [], $nav = '') {
    global $SERVICES, $SERVICE_GROUPS;
    $canonical = SITE_URL . $path;
    $cur = fn($k) => $nav === $k ? ' aria-current="page"' : '';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if (!IS_LIVE || $noindex): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= BRAND ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= SITE_URL ?>/assets/img/founder.jpg">
<meta name="theme-color" content="#0b0b0b">
<link rel="icon" href="/assets/img/nri-logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/site.css?v=<?= filemtime(__DIR__ . '/../assets/css/site.css') ?>">
<?php if (IS_LIVE): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= GA4_ID ?: ADS_ID ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  <?php if (GA4_ID): ?>gtag('config', '<?= GA4_ID ?>');<?php endif; ?>
  gtag('config', '<?= ADS_ID ?>');
</script>
<?php endif; ?>
<script type="application/ld+json"><?= json_encode(org_schema(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php foreach ($schema as $s): ?><script type="application/ld+json"><?= json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endforeach; ?>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="i-phone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></symbol>
<symbol id="i-wa" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.2-.3-.3-.6-.4zM12 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 1 1 12 21.8zm8.4-18.2A11.8 11.8 0 0 0 1.7 17.8L0 24l6.3-1.7A11.8 11.8 0 0 0 24 12a11.7 11.7 0 0 0-3.6-8.4z"/></symbol>
<symbol id="i-doc-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M9 15l2 2 4-4"/></symbol>
<symbol id="i-register" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4zM8 9h8M8 13h8M8 17h4"/></symbol>
<symbol id="i-key" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="15.5" r="4.5"/><path d="M10.7 12.3L21 2M17 6l3 3M15 8l2 2"/></symbol>
<symbol id="i-folder" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></symbol>
<symbol id="i-shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/></symbol>
<symbol id="i-tree" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22v-7M12 15l-4-4M12 15l4-4M6 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zM18 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zM12 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></symbol>
<symbol id="i-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10l9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></symbol>
<symbol id="i-family" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></symbol>
<symbol id="i-will" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M8 17c1.5-2 2.5-2 3 0s1.5 2 3 0M8 12h8"/></symbol>
<symbol id="i-court" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V10M9 21V10M15 21V10M19 21V10M2 10l10-6 10 6z"/></symbol>
<symbol id="i-percent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 5L5 19M6.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5zM17.5 20a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/></symbol>
<symbol id="i-mail" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zM22 6l-10 7L2 6"/></symbol>
<symbol id="i-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0zM12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/></symbol>
<symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
<symbol id="i-video" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 7l-7 5 7 5zM1 5h15v14H1z"/></symbol>
<symbol id="i-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></symbol>
<symbol id="i-globe" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></symbol>
<symbol id="i-chat" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></symbol>
<symbol id="i-lock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
<symbol id="i-star" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></symbol>
<symbol id="i-build" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6M9 10h.01M15 10h.01"/></symbol>
<symbol id="i-rings" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="14" r="6"/><circle cx="15" cy="14" r="6"/><path d="M10 4l2-2 2 2-2 2z"/></symbol>
<symbol id="i-heart" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></symbol>
<symbol id="i-alert" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l10 18H2zM12 9v5M12 17h.01"/></symbol>
<symbol id="i-bag" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h12l2 6H4zM4 8v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8M9 13h6"/></symbol>
<symbol id="i-handshake" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 17l2 2a1 1 0 0 0 1.4 0l5.6-5.6a2 2 0 0 0 0-2.8L15 5.6l-3 3-1.5-1.5L14 3.6M3 11l5.6-5.6a2 2 0 0 1 2.8 0M3 11l7 7M3 11l-1 1M21 11l1 1"/></symbol>
<symbol id="i-briefcase" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 7h20v13H2zM16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2M2 13h20"/></symbol>
<symbol id="i-pen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
<symbol id="i-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></symbol>
<symbol id="i-plane" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></symbol>
<symbol id="i-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
<symbol id="i-stamp" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6v5l2 4H7l2-4zM4 15h16v3H4zM6 21h12"/></symbol>
<symbol id="i-gift" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12v10H4V12M2 7h20v5H2zM12 22V7M12 7H7.5a2.5 2.5 0 1 1 0-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 1 0 0-5C13 2 12 7 12 7z"/></symbol>
<symbol id="i-bank" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M3 10h18M12 3l9 5H3zM6 10v8M10 10v8M14 10v8M18 10v8"/></symbol>
<symbol id="i-field" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20h20M5 20c0-4 2-7 7-8M19 20c0-4-2-7-7-8M12 20V8M12 8c0-3 2-5 5-5 0 3-2 5-5 5zM12 8C12 5 10 3 7 3c0 3 2 5 5 5z"/></symbol>
<symbol id="i-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></symbol>
</defs></svg>

<a class="skip" href="#main">Skip to content</a>

<div class="topbar">
  <div class="wrap">
    <div class="tb-left"><span><?= icon('pin') ?>Chennai · <?= ADDRESS_NOTE ?></span><span class="tb-hours"><?= icon('clock') ?><?= HOURS ?></span></div>
    <div class="tb-links">
      <a href="mailto:<?= EMAIL ?>" class="tb-mail"><?= icon('mail') ?><?= EMAIL ?></a>
      <a href="tel:<?= PHONE ?>"><?= icon('phone') ?><?= PHONE_SHOW ?></a>
    </div>
  </div>
</div>

<header class="nav">
  <div class="wrap">
    <a href="/" class="logo"><img src="/assets/img/nri-logo.png" alt="<?= BRAND ?>" width="300" height="70"></a>
    <nav aria-label="Main">
      <ul id="menu">
        <li class="has-mega">
          <a href="/services/"<?= $cur('services') ?>>Services</a>
          <button class="sub-toggle" aria-label="Show services" aria-expanded="false"><?= icon('chev') ?></button>
          <div class="mega">
            <?php foreach ($SERVICE_GROUPS as $gKey => $gLabel): ?>
            <div>
              <h5><?= e($gLabel) ?></h5>
              <?php foreach ($SERVICES as $mSlug => $m): if ($m['group'] !== $gKey) continue; ?>
              <a href="/services/<?= $mSlug ?>"><?= e($m['title']) ?></a>
              <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
          </div>
        </li>
        <li><a href="/how-it-works"<?= $cur('how') ?>>How It Works</a></li>
        <li><a href="/about"<?= $cur('about') ?>>About Us</a></li>
        <li><a href="/#faq">FAQs</a></li>
        <li><a href="/contact"<?= $cur('contact') ?>>Contact</a></li>
      </ul>
    </nav>
    <div class="nav-cta">
      <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-sm"><?= icon('wa') ?>WhatsApp</a>
      <a href="/contact" class="btn btn-gold btn-sm">Book a Consultation</a>
    </div>
    <button class="burger" aria-label="Menu" aria-expanded="false" aria-controls="menu">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
    </button>
  </div>
</header>

<main id="main">
<?php
}

function page_footer($cta = true) {
    global $SERVICES, $FAQ_SCHEMA;
    if ($cta) echo cta_band();
?>
</main>

<footer>
  <div class="wrap">
    <div class="foot">
      <div>
        <span class="foot-logo"><img src="/assets/img/nri-logo.png" alt="<?= BRAND ?>" width="300" height="70" loading="lazy"></span>
        <p>Legal help for NRIs and Indians abroad with property, family, inheritance and court matters in Tamil Nadu. Founded by Advocate <?= FOUNDER ?>.</p>
        <div class="foot-cta">
          <a href="tel:<?= PHONE ?>" class="btn btn-gold btn-sm"><?= icon('phone') ?>Call</a>
          <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="btn btn-wa btn-sm"><?= icon('wa') ?>WhatsApp</a>
        </div>
      </div>
      <div>
        <h4>Services</h4>
        <ul class="foot-links two">
          <?php foreach ($SERVICES as $fSlug => $f): ?><li><a href="/services/<?= $fSlug ?>"><?= e($f['title']) ?></a></li><?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h4>Firm</h4>
        <ul class="foot-links">
          <li><a href="/how-it-works">How It Works</a></li>
          <li><a href="/about">About Us</a></li>
          <li><a href="/#faq">FAQs</a></li>
          <li><a href="/contact">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Office</h4>
        <p><?= e(ADDRESS) ?><br><span class="muted">(<?= ADDRESS_NOTE ?>)</span></p>
        <p><a href="tel:<?= PHONE ?>"><?= PHONE_SHOW ?></a></p>
        <p><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></p>
        <p><?= HOURS ?></p>
      </div>
    </div>
    <p class="disclaimer">Disclaimer: As per the rules of the Bar Council of India, advocates are not permitted to solicit work or advertise. This website provides general information only and does not constitute legal advice or create an advocate–client relationship. <a href="/disclaimer">Read the full disclaimer</a>.</p>
    <div class="foot-bottom">
      <span>© <?= date('Y') ?> <?= BRAND ?>. All rights reserved.</span>
      <nav aria-label="Legal"><a href="/privacy-policy">Privacy Policy</a><a href="/terms-and-conditions">Terms &amp; Conditions</a><a href="/disclaimer">Disclaimer</a></nav>
    </div>
  </div>
</footer>

<div class="mbar">
  <a href="tel:<?= PHONE ?>"><?= icon('phone') ?>Call</a>
  <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= icon('wa') ?>WhatsApp</a>
</div>

<?php if ($FAQ_SCHEMA): ?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $FAQ_SCHEMA], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
<script>window.SITE = { live: <?= IS_LIVE ? 'true' : 'false' ?>, convCall: "<?= CONV_CALL ?>", convWa: "<?= CONV_WHATSAPP ?>", phone: "<?= PHONE_SHOW ?>" };</script>
<script src="/assets/js/site.js?v=<?= filemtime(__DIR__ . '/../assets/js/site.js') ?>" defer></script>
</body>
</html>
<?php
}

/* ---------- components ---------- */

function lead_form($preselect = '', $heading = 'Talk to an NRI lawyer', $sub = 'Tell us briefly what you need. We reply on WhatsApp, usually the same day.') {
    global $FORM_SERVICES, $COUNTRIES;
    ob_start(); ?>
    <div class="form-card">
      <h3><?= e($heading) ?></h3>
      <p class="form-sub"><?= e($sub) ?></p>
      <form class="lead-form" novalidate>
        <input type="text" name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
        <div class="field"><label for="f-name-<?= $u = substr(md5($heading . $preselect), 0, 6) ?>">Your name</label><input id="f-name-<?= $u ?>" type="text" name="name" autocomplete="name" required><div class="err"></div></div>
        <div class="field"><label for="f-mob-<?= $u ?>">WhatsApp number with country code</label><input id="f-mob-<?= $u ?>" type="tel" name="mobile" placeholder="+1 555 123 4567" autocomplete="tel" required><div class="err"></div></div>
        <div class="field-row">
          <div class="field"><label for="f-cty-<?= $u ?>">Country you live in</label>
            <select id="f-cty-<?= $u ?>" name="country" required><option value="">Select country</option><?php foreach ($COUNTRIES as $c): ?><option><?= e($c) ?></option><?php endforeach; ?></select><div class="err"></div></div>
          <div class="field"><label for="f-mat-<?= $u ?>">What do you need help with?</label>
            <select id="f-mat-<?= $u ?>" name="matter" required><option value="">Select service</option><?php foreach ($FORM_SERVICES as $s): ?><option<?= $s === $preselect ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select><div class="err"></div></div>
        </div>
        <div class="field"><label for="f-eml-<?= $u ?>">Email (optional)</label><input id="f-eml-<?= $u ?>" type="email" name="email" maxlength="120" autocomplete="email"><div class="err"></div></div>
        <div class="field"><label for="f-msg-<?= $u ?>">Briefly, your matter (optional)</label><textarea id="f-msg-<?= $u ?>" name="message" rows="3"></textarea></div>
        <button type="submit" class="btn btn-gold">Request a call back</button>
        <p class="form-note"><?= icon('lock') ?>Confidential. Used only to contact you. <a href="/privacy-policy">Privacy policy</a></p>
      </form>
    </div>
    <?php return ob_get_clean();
}

function faq(array $items) {
    global $FAQ_SCHEMA;
    $h = '<div class="faq-list">';
    foreach ($items as [$q, $a]) {
        $h .= '<details><summary>' . e($q) . '</summary><p>' . e($a) . '</p></details>';
        $FAQ_SCHEMA[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
    }
    return $h . '</div>';
}

function service_card($slug) {
    global $SERVICES;
    $s = $SERVICES[$slug];
    return '<a class="svc-card" href="/services/' . e($slug) . '"><span class="ic">' . icon($s['icon']) . '</span>'
         . '<h3>' . e($s['title']) . '</h3><p>' . e($s['short']) . '</p><span class="more">Learn more ' . icon('arrow') . '</span></a>';
}

function process_steps() {
    $steps = [
      ['chat', 'Tell us what happened', 'WhatsApp, call or fill in the form, from any country. We tell you if we can help and which documents to send.'],
      ['video', 'Video consultation', 'At a time that suits your time zone. The advocate reviews your documents and explains your options.'],
      ['key', 'Clear quote & authority', 'You get a quote before any work starts. If someone must act for you, we prepare the power of attorney.'],
      ['check', 'We act, you stay updated', 'We handle the offices and courts in Tamil Nadu and update you on WhatsApp or email after every step.'],
    ];
    $h = '<ol class="process-steps">';
    foreach ($steps as $i => [$ic, $t, $x]) {
        $h .= '<li><span class="num">' . ($i + 1) . '</span><span class="ic">' . icon($ic) . '</span><b>' . e($t) . '</b><span>' . e($x) . '</span></li>';
    }
    return $h . '</ol>';
}

function reviews_section($title = 'What NRI clients say') {
    global $REVIEWS;
    ob_start(); ?>
    <section class="reviews" id="reviews">
      <div class="wrap">
        <div class="sec-head">
          <div><div class="eyebrow">Client reviews</div><h2 class="sec-title"><?= e($title) ?></h2></div>
        </div>
        <div class="review-grid">
          <?php foreach ($REVIEWS as [$n, $tag, $txt]): ?>
          <figure class="review"><div class="stars" aria-label="5 out of 5 stars">★★★★★</div><blockquote>“<?= e($txt) ?>”</blockquote><figcaption><b><?= e($n) ?></b><span><?= e($tag) ?></span></figcaption></figure>
          <?php endforeach; ?>
        </div>
        <p class="t-note">Reviews reflect individual client experiences. Every case is different, and past results do not guarantee a similar outcome.</p>
      </div>
    </section>
    <?php return ob_get_clean();
}

function timezone_box() {
    return '<div class="tz-box"><span class="ic">' . icon('globe') . '</span><div><b>Our office: Monday to Saturday, 9 am – 8 pm India time</b>'
         . '<span class="tz-local" data-tz-local>We can arrange early or late calls to suit your time zone.</span></div></div>';
}

function cta_band($title = 'Living abroad with a legal matter in Tamil Nadu?', $text = 'Message us on WhatsApp or book a video consultation. We reply in your time zone.') {
    return '<section class="cta"><div class="wrap"><div><h2>' . e($title) . '</h2><p>' . e($text) . '</p></div><div class="btns">'
        . '<a href="' . e(wa_link()) . '" target="_blank" rel="noopener" class="btn btn-wa">' . icon('wa') . 'WhatsApp us</a>'
        . '<a href="/contact" class="btn btn-gold">Book a consultation</a>'
        . '</div></div></section>';
}

function breadcrumb_schema(array $items) {
    $list = []; $i = 1;
    foreach ($items as $name => $path) $list[] = ['@type' => 'ListItem', 'position' => $i++, 'name' => $name, 'item' => SITE_URL . $path];
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}
