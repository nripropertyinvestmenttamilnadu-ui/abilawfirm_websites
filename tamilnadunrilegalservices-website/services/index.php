<?php
require __DIR__ . '/../inc/layout.php';
page_header(
  'NRI Legal Services | All Services for Property, Family & Court Matters in Tamil Nadu | ' . BRAND,
  'Every legal service we offer NRIs with matters in Tamil Nadu: property verification, sale and purchase, power of attorney, documents, disputes, inheritance, partition, tenants, divorce, wills, court cases and tax.',
  '/services/', false, [breadcrumb_schema(['Home' => '/', 'Services' => '/services/'])], 'services');
?>
<section class="hero hero-inner">
  <div class="wrap one">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <span aria-current="page">Services</span></nav>
      <div class="eyebrow">Our services</div>
      <h1>Legal services for NRIs, <span class="gold">organised by what you need</span></h1>
      <p class="lead">Find your situation below. Every service can be handled while you live abroad, through video consultations, power of attorney and regular updates.</p>
    </div>
  </div>
</section>

<?php foreach ($SERVICE_GROUPS as $gKey => $gLabel): ?>
<section class="svc-group">
  <div class="wrap">
    <h2 class="group-title"><?= e($gLabel) ?></h2>
    <div class="svc-grid">
      <?php foreach ($SERVICES as $slug => $s) if ($s['group'] === $gKey) echo service_card($slug); ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="process" id="process">
  <div class="wrap">
    <div class="sec-head center"><div class="eyebrow">How it works</div><h2 class="sec-title">The same simple process for every matter</h2></div>
    <?= process_steps() ?>
  </div>
</section>

<?php page_footer(); ?>
