<?php
require_once __DIR__ . '/layout.php';
function legal_page($slug, $title, $body) {
    page_header($title . ' | ' . BRAND, $title . ' for the ' . BRAND . ' website.', '/' . $slug,
        false, [breadcrumb_schema(['Home' => '/', $title => '/' . $slug])]);
    echo '<section class="hero hero-inner"><div class="wrap one"><div>'
       . '<nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <span aria-current="page">' . e($title) . '</span></nav>'
       . '<div class="eyebrow">Legal</div><h1>' . e($title) . '</h1><p class="lead">Last updated: 11 December 2026</p>'
       . '</div></div></section><section class="legal-sec"><div class="wrap"><div class="legal">' . $body . '</div></div></section>';
    page_footer(false);
}
