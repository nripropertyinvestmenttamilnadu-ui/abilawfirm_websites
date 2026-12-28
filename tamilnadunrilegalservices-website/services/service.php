<?php
/** One template for every service page: /services/<slug> (see .htaccess). Content: $SERVICES in inc/data.php */
require __DIR__ . '/../inc/layout.php';

$slug = preg_replace('/[^a-z0-9-]/', '', $_GET['s'] ?? '');
if (!isset($SERVICES[$slug])) {
    http_response_code(404);
    require __DIR__ . '/../404.php';
    exit;
}
$s = $SERVICES[$slug];
$path = '/services/' . $slug;
[$q, $a] = $s['answer'];

// map the service to the enquiry form option
$PRESELECT = [
  'property-verification' => 'Property Verification', 'property-purchase-sale' => 'Property Sale / Purchase',
  'power-of-attorney' => 'Power of Attorney', 'property-documents' => 'Property Documents',
  'property-disputes' => 'Property Dispute / Encroachment', 'partition-inheritance' => 'Partition / Family Property',
  'tenant-rental' => 'Tenant / Rental Problem', 'divorce-family' => 'Divorce / Family', 'wills-estate' => 'Will / Estate',
  'court-cases' => 'Court Case', 'tax-banking' => 'Tax / Repatriation',
  'land-development' => 'Land Development / Builder',
  'adoption' => 'Adoption', 'criminal-cases-bail' => 'Criminal Case / Bail', 'consumer-complaints' => 'Consumer Complaint',
  'arbitration-mediation' => 'Arbitration / Business Dispute', 'business-company' => 'Company / Business Setup',
  'contracts-ip' => 'Contracts / Trademark',
  'property-registration' => 'Property Registration', 'gift-settlement-release' => 'Gift / Settlement / Release Deed',
  'home-loan-mortgage' => 'Home Loan / Mortgage', 'agricultural-land' => 'Agricultural Land', 'property-protection' => 'Property Protection',
];

$FAQ_SCHEMA[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
// Titles that already say "NRI" don't repeat it; the brand is left out so Google can show the full title
page_header(
  $s['title'] . (str_contains($s['title'], 'NRI') ? ' in Tamil Nadu' : (str_contains($s['title'], 'Tamil Nadu') ? ' for NRIs' : ' for NRIs in Tamil Nadu')),
  $s['short'] . ' Handled from Chennai while you live abroad.',
  $path, false, [
    breadcrumb_schema(['Home' => '/', 'Services' => '/services/', $s['title'] => $path]),
    ['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $s['title'], 'serviceType' => $s['title'],
     'description' => $s['intro'], 'url' => SITE_URL . $path, 'areaServed' => ['Tamil Nadu', 'Worldwide'], 'provider' => ['@id' => SITE_URL . '/#firm']],
    ['@context' => 'https://schema.org', '@type' => 'WebPage', 'url' => SITE_URL . $path, 'name' => $s['title'],
     'author' => author_schema(), 'reviewedBy' => author_schema(), 'lastReviewed' => REVIEWED_ON, 'publisher' => ['@id' => SITE_URL . '/#firm']],
  ], 'services');
$related = array_slice(array_values(array_filter(array_keys($SERVICES), fn($k) => $k !== $slug && $SERVICES[$k]['group'] === $s['group'])), 0, 3);
if (count($related) < 3) $related = array_slice(array_merge($related, array_values(array_filter(array_keys($SERVICES), fn($k) => $k !== $slug && !in_array($k, $related)))), 0, 3);
?>
<section class="hero hero-inner">
  <div class="wrap">
    <div class="hero-copy">
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <a href="/services/">Services</a> <span>/</span> <span aria-current="page"><?= e($s['title']) ?></span></nav>
      <div class="eyebrow">NRI legal services · Tamil Nadu</div>
      <h1><?= e($s['title']) ?></h1>
      <p class="lead"><?= e($s['intro']) ?></p>
      <div class="ctas">
        <a href="<?= e(wa_link('Hello Tamil Nadu NRI Legal Services, I live abroad and need help with: ' . $s['title'] . '.')) ?>" target="_blank" rel="noopener" class="btn btn-wa"><?= icon('wa') ?>WhatsApp us</a>
        <a href="#enquire" class="btn btn-outline">Request a call back</a>
      </div>
    </div>
    <div id="enquire"><?= lead_form($PRESELECT[$slug] ?? '', 'Get help with this') ?></div>
  </div>
</section>

<section class="qa-sec">
  <div class="wrap">
    <div class="qa-box">
      <div class="eyebrow">Quick answer</div>
      <h2><?= e($q) ?></h2>
      <p><?= e($a) ?></p>
      <div class="byline"><img src="/assets/img/founder.jpg" alt="" width="44" height="44" loading="lazy"><span>Written and reviewed by <a href="/about"><b>Advocate <?= FOUNDER ?></b></a>, Founder · Last reviewed <time datetime="<?= REVIEWED_ON ?>"><?= date('j F Y', strtotime(REVIEWED_ON)) ?></time></span></div>
    </div>
  </div>
</section>

<section class="svc-detail">
  <div class="wrap">
    <?php if (!empty($s['when'])): ?>
    <div class="when-box">
      <h2>When you need this</h2>
      <ul class="when-list"><?php foreach ($s['when'] as $w): ?><li><?= icon('arrow') ?><span><?= e($w) ?></span></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>
    <div class="detail-grid">
      <div class="detail-card">
        <h2>What we handle</h2>
        <ul class="ticks"><?php foreach ($s['handle'] as $h): ?><li><?= icon('check') ?><span><?= e($h) ?></span></li><?php endforeach; ?></ul>
      </div>
      <div class="detail-card">
        <h2>Documents to keep ready</h2>
        <ul class="ticks docs"><?php foreach ($s['docs'] as $d): ?><li><?= icon('doc-check') ?><span><?= e($d) ?></span></li><?php endforeach; ?></ul>
        <p class="note">Scans on WhatsApp or email are enough to start. We tell you if any originals are needed.</p>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($SERVICE_STEPS[$slug])): $st = $SERVICE_STEPS[$slug]; ?>
<section class="steps-sec">
  <div class="wrap">
    <div class="sec-head"><div class="eyebrow">Step by step</div><h2 class="sec-title">How the work is done</h2></div>
    <ol class="timeline" style="--n:<?= count($st) ?>"><?php foreach ($st as $i => [$t, $d]): ?>
      <li><span class="t-num"><?= $i + 1 ?></span><b><?= e($t) ?></b><span><?= e($d) ?></span></li><?php endforeach; ?>
    </ol>
  </div>
</section>
<?php endif; ?>

<section class="process">
  <div class="wrap">
    <div class="sec-head center"><div class="eyebrow">How it works from abroad</div><h2 class="sec-title">Four simple steps</h2></div>
    <?= process_steps() ?>
    <?= timezone_box() ?>
  </div>
</section>

<section class="faq-sec">
  <div class="wrap narrow">
    <div class="sec-head center"><div class="eyebrow">FAQs</div><h2 class="sec-title">Questions about <?= e(mb_strtolower($s['title'])) ?></h2></div>
    <?= faq($s['faqs']) ?>
  </div>
</section>

<?= reviews_section() ?>

<section class="related">
  <div class="wrap">
    <div class="sec-head"><div class="eyebrow">Related services</div><h2 class="sec-title">You may also need</h2></div>
    <div class="svc-grid three"><?php foreach ($related as $r) echo service_card($r); ?></div>
  </div>
</section>

<?php page_footer(); ?>
