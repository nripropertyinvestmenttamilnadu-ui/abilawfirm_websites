<?php
/**
 * Tamil Nadu NRI Legal Services: landing page settings.
 * Change contact details here and they update everywhere.
 *
 * STAGING vs LIVE is detected from the domain (see LIVE_HOSTS):
 *  - temporary domain: hidden from Google, no analytics, test enquiries NOT pushed to the CRM
 *  - live domain: indexed, analytics on, enquiries pushed to the CRM
 */

const BRAND       = 'Tamil Nadu NRI Legal Services';
const SITE_URL    = 'https://landing.tamilnadunrilegalservices.com';   // canonical (live) address
const LIVE_HOSTS  = ['tamilnadunrilegalservices.com'];             // add the real domain(s) here
const PHONE       = '+917397320417';
const PHONE_SHOW  = '+91 73973 20417';
const WA_NUMBER   = '917397320417';
const EMAIL       = 'tamilnadunrilegalservices@gmail.com';
const ADDRESS     = '105/51 Rahman Manzil, 1st Floor, Armenian Street, George Town, Chennai, Tamil Nadu 600001';
const ADDRESS_NOTE = 'Opposite the Madras High Court';
const CONSULT_FEE = '₹5,000';

// Analytics (only loaded on the live domain). GA4_ID left empty: no GA4 tag was found on the old site.
const GA4_ID        = '';
const ADS_ID        = 'AW-16746237443';
const CONV_CALL     = 'AW-16746237443/Iih5COHks8AdEIOcnbE-';
const CONV_WHATSAPP = 'AW-16746237443/hQGiCOTks8AdEIOcnbE-';
// Lead form conversions are counted by Google Ads from visits to /thank-you (URL rule), using the
// Google tag that loads on that page. No form conversion code is needed on the site.

$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
$live = false;
foreach (LIVE_HOSTS as $h) { if ($host === $h || str_ends_with($host, '.' . $h)) $live = true; }
define('IS_LIVE', $live);
if (!IS_LIVE && !headers_sent()) header('X-Robots-Tag: noindex, nofollow');

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
// WhatsApp link. The default message follows the page version (?service=...), so the team sees the topic at once.
function wa_link($text = null) {
    $text = $text ?? ($GLOBALS['PAGE']['wa'] ?? 'a legal matter in Tamil Nadu');
    if (strpos($text, 'Hello') !== 0) $text = 'Hello Tamil Nadu NRI Legal Services, I live abroad and need help with ' . $text . '.';
    return 'https://api.whatsapp.com/send?phone=' . WA_NUMBER . '&text=' . rawurlencode($text);
}
function icon($name) { return '<svg aria-hidden="true"><use href="#i-' . e($name) . '"/></svg>'; }

// Service list in the enquiry form (this exact text is sent to the CRM as "service")
$SERVICES = [
  'Divorce / Family', 'Property Verification', 'Property Documents', 'Property Dispute / Encroachment',
  'Property Sale / Purchase', 'Tenant / Rental Problem', 'Power of Attorney', 'Deed / Registration', 'Legal Heir / Succession',
  'Partition / Family Property', 'Will / Estate', 'Tax / Repatriation', 'Other',
];

// Page versions for Google Ads: /?service=divorce|property|poa|documents|heir|general (anything else = general)
// 'wa' = topic used in the WhatsApp message on that version
$PAGE_VARIANTS = [
  'general' => [
    'title'   => 'NRI Legal Services in Tamil Nadu | Property, Family & Succession | ' . BRAND,
    'desc'    => 'Legal help for NRIs with matters in Tamil Nadu: divorce and family cases, property, power of attorney, legal heir and succession. Video consultations, no need to travel.',
    'eyebrow' => 'For Indians Living Abroad',
    'h1'      => 'NRI Legal Services in Tamil Nadu –',
    'h1gold'  => 'Property, Family & Succession, Handled for You',
    'lead'    => 'Divorce, property, power of attorney and inheritance matters in Tamil Nadu, handled by our advocates in Chennai while you stay abroad.',
    'points'  => [
      ['Founded by an advocate who lived in the USA', ' and knows NRI challenges first-hand'],
      ['One team for family, property and succession', ' matters across Tamil Nadu'],
      ['Transparent quote upfront', ', no hidden charges'],
      ['Regular updates', ' on WhatsApp & email, in your time zone'],
    ],
    'service' => '',
    'form'    => 'Talk to an NRI Lawyer',
    'wa'      => 'a legal matter in Tamil Nadu',
  ],
  'divorce' => [
    'title'   => 'NRI Divorce Lawyer in Tamil Nadu | Mutual & Contested Divorce | ' . BRAND,
    'desc'    => 'NRI divorce and family cases in Tamil Nadu: mutual consent and contested divorce, maintenance and child custody, handled while you live abroad.',
    'eyebrow' => 'NRI Divorce & Family',
    'h1'      => 'NRI Divorce & Family Cases in Tamil Nadu –',
    'h1gold'  => 'Handled While You Live Abroad',
    'lead'    => 'Mutual consent or contested divorce, maintenance, child custody and other NRI marriage matters in Tamil Nadu family courts, with as little travel as possible.',
    'points'  => [
      ['Mutual consent and contested divorce', ' in Tamil Nadu family courts'],
      ['Maintenance, child custody and NRI marriage issues', ' handled with discretion'],
      ['Power of attorney and video conferencing', ' where the court permits, to reduce travel'],
      ['Transparent quote upfront', ', no hidden charges'],
    ],
    'service' => 'Divorce / Family',
    'form'    => 'Discuss Your Divorce Case',
    'wa'      => 'a divorce / family case in Tamil Nadu',
  ],
  'property' => [
    'title'   => 'NRI Property Lawyer in Tamil Nadu | Verification, Disputes & Sale | ' . BRAND,
    'desc'    => 'Protect your property in Tamil Nadu while you live abroad: property verification with photos, documents, encroachment and disputes, tenants, sale and purchase.',
    'eyebrow' => 'NRI Property Services',
    'h1'      => 'Your Property in Tamil Nadu,',
    'h1gold'  => 'Protected While You Live Abroad',
    'lead'    => 'Verification, documents, disputes, encroachment, tenants, sale and purchase: our team in Chennai checks and acts on the ground for you.',
    'points'  => [
      ['Property verified on the ground', ', with photos and English translations'],
      ['Encroachment, fraudulent deeds and POA misuse', ' handled quickly'],
      ['Sale and purchase through POA', ', without travelling back'],
      ['Transparent quote upfront', ', no hidden charges'],
    ],
    'service' => 'Property Verification',
    'form'    => 'Protect Your Property',
    'wa'      => 'my property in Tamil Nadu',
  ],
  'poa' => [
    'title'   => 'Power of Attorney for NRIs | Tamil Nadu | ' . BRAND,
    'desc'    => 'Power of attorney for NRIs: drafted for you, attested abroad and used correctly in Tamil Nadu. Help with misused POAs and revocation.',
    'eyebrow' => 'Power of Attorney for NRIs',
    'h1'      => 'Power of Attorney for NRIs –',
    'h1gold'  => 'Drafted, Attested Abroad and Used Correctly in Tamil Nadu',
    'lead'    => 'We draft the POA, guide you through attestation where you live, complete the formalities in Tamil Nadu, and act if a POA is being misused.',
    'points'  => [
      ['Drafted for your exact purpose', ', so it is accepted when it is used'],
      ['Step-by-step guidance', ' for attestation at the embassy, consulate or notary abroad'],
      ['Misused POA?', ' We help you revoke it and protect your property'],
      ['Transparent quote upfront', ', no hidden charges'],
    ],
    'service' => 'Power of Attorney',
    'form'    => 'Get Help With Your POA',
    'wa'      => 'a power of attorney for Tamil Nadu',
  ],
  'documents' => [
    'title'   => 'Power of Attorney, Sale Deed & Registration for NRIs | Tamil Nadu | ' . BRAND,
    'desc'    => 'Power of attorney, sale deed, gift deed and settlement deed drafting and registration in Tamil Nadu for NRIs, handled from abroad.',
    'eyebrow' => 'NRI Documents & Registration',
    'h1'      => 'Power of Attorney, Sale Deed & Registration for NRIs –',
    'h1gold'  => 'Handled From Abroad',
    'lead'    => 'We draft your power of attorney and deeds, check the title and documents before anything is signed, and coordinate the registration in Tamil Nadu, keeping you updated wherever you live.',
    'points'  => [
      ['Power of attorney', ' drafted for sale, purchase or registration, with guidance for attestation abroad'],
      ['Sale, gift and settlement deeds', ' drafted and checked before signing'],
      ['Registration in Tamil Nadu', ' at the Sub-Registrar office, coordinated for you'],
      ['Transparent quote upfront', ', no hidden charges'],
    ],
    'service' => 'Deed / Registration',
    'form'    => 'Get Help With Your Deed',
    'wa'      => 'a deed / registration in Tamil Nadu (POA, sale, gift or settlement deed)',
  ],
  'heir' => [
    'title'   => 'Legal Heir Certificate & Succession for NRIs | Tamil Nadu | ' . BRAND,
    'desc'    => 'Legal heir certificate, succession certificate, probate, patta transfer and partition of family property in Tamil Nadu, without travelling back.',
    'eyebrow' => 'Legal Heir & Succession',
    'h1'      => 'Legal Heir Certificate, Succession & Inheritance in Tamil Nadu –',
    'h1gold'  => 'Without Travelling Back',
    'lead'    => 'After the loss of a family member, we handle the certificates, transfers and family property matters in Tamil Nadu so you don\'t have to fly down for each step.',
    'points'  => [
      ['Legal heir and succession certificates', ' obtained for you'],
      ['Patta transfer and probate', ' after a death in the family'],
      ['Partition of family property', ', by agreement or through the court'],
      ['Transparent quote upfront', ', no hidden charges'],
    ],
    'service' => 'Legal Heir / Succession',
    'form'    => 'Discuss Your Inheritance',
    'wa'      => 'a legal heir / inheritance matter in Tamil Nadu',
  ],
];
$svcKey = is_string($_GET['service'] ?? null) ? strtolower(trim($_GET['service'])) : '';
$PAGE = $PAGE_VARIANTS[$svcKey] ?? $PAGE_VARIANTS['general'];
$COUNTRIES = ['USA', 'Canada', 'United Kingdom', 'Australia', 'New Zealand', 'Singapore', 'Malaysia', 'UAE',
  'Saudi Arabia', 'Qatar', 'Kuwait', 'Oman', 'Bahrain', 'Germany', 'Other Europe', 'India', 'Other'];
