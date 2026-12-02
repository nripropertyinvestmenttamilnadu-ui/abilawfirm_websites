<?php
/**
 * civil.abilawfirm.in: settings and hero text for each Google Ads ad group.
 * Text marked [CONFIRM: ...] is a placeholder: replace it before going live
 * (check with: grep -rn CONFIRM index.php thank-you.php inc/).
 */

// Page base path: '' on the live site, '/preview-xxxx' when this copy runs in a preview folder.
$BASE = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$BASE = preg_replace('#/ajax$#', '', $BASE);
define('BASE', $BASE);
// Live = the real domain AND not inside a preview folder. Tags and conversions only load when live.
define('IS_LIVE', strtolower($_SERVER['HTTP_HOST'] ?? '') === 'civil.abilawfirm.in' && BASE === '');

const SITE_URL   = 'https://civil.abilawfirm.in';
const PHONE      = '+918124035811';
const PHONE_SHOW = '+91 81240 35811';
const WA_NUMBER  = '918124035811';
const EMAIL      = 'abirami@abilawfirm.in';
const ADDRESS    = "1st Floor, Rahman Manzil, 105/51, Armenian St, Parry's Corner, George Town, Chennai, Tamil Nadu 600001";
const ADDRESS_SHORT = "Opposite Madras High Court, Parry's Corner, George Town, Chennai 600001";
const GEO_LAT    = 13.0900751;
const GEO_LNG    = 80.2881926;
const HOURS_TEXT = 'Mon–Sat 9am–8pm [CONFIRM: opening hours]';
const HOURS_SCHEMA = ['Mo-Sa 09:00-20:00'];          // [CONFIRM] must match HOURS_TEXT
const CONSULT_FEE = '₹[CONFIRM: consultation fee]';
const REPLY_TIME  = '[CONFIRM: number] working hours';
const GBP_URL    = 'https://www.google.com/maps?cid=5090015352459920658';   // Google Business Profile (from the existing reviews link)
const REVIEWS_URL = "https://www.google.com/maps/place/ABI+LAW+FIRM/@13.0900751,80.2881926,17z/data=!4m8!3m7!1s0x3a526fe1bc99557b:0x46a35dfeb8a88512!8m2!3d13.0900751!4d80.2881926!9m1!1b1!16s%2Fg%2F11x2pz146v";
const TAMIL_LINE = 'தமிழில் பேசலாம் – எங்களை அழைக்கவும்';   // [CONFIRM: Tamil wording]

// Tracking (unchanged from the previous page)
const GTM_ID        = 'GTM-TW32B6JJ';
const GA4_ID        = 'G-ZB0QL8RT9E';
const ADS_ID        = 'AW-16746237443';
const CONV_CALL     = 'AW-16746237443/sfeVCP23gcAdEIOcnbE-';
const CONV_WHATSAPP = 'AW-16746237443/XH4kCIC4gcAdEIOcnbE-';
// "GC - Lead Form" conversion, fired once on /thank-you after a real submit. Empty = not fired.
const CONV_FORM     = '';   // [CONFIRM: GC Lead Form label, e.g. 'AW-16746237443/AbCdEf123']

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
// Escape, then highlight any [CONFIRM: ...] placeholder so it is easy to spot
function t($s) { return preg_replace('/\[CONFIRM[^\]]*\]/', '<mark class="confirm">$0</mark>', e($s)); }
function wa_link($text = 'Hello Abi Law Firm, I would like to schedule a consultation regarding a legal matter.') {
    return 'https://api.whatsapp.com/send?phone=' . WA_NUMBER . '&text=' . rawurlencode($text);
}
function directions_link() { return 'https://www.google.com/maps/dir/?api=1&destination=' . GEO_LAT . ',' . GEO_LNG; }
// Short Tamil line under section headings ($mark = show the [CONFIRM] marker, used once in the hero)
function tamil($mark = false) {
    return '<p class="ta"><span lang="ta">' . e(TAMIL_LINE) . '</span>' . ($mark ? ' <mark class="confirm">[CONFIRM: Tamil wording]</mark>' : '') . '</p>';
}

// Form service list (this exact text goes to the CRM as "service")
$SERVICES = ['Civil Litigation', 'Property / Land Dispute', 'Deed / Registration', 'High Court Matter', 'Criminal Case / Bail',
  'Consumer Complaint', 'Money / Loan Recovery', 'Contract / Agreement Dispute', 'Arbitration',
  'Property Document Verification', 'Other Services'];

// Hero per Google Ads ad group: /?service=civil|property|criminal|registration|high-court (anything else = general)
$VARIANTS = [
  'general' => [
    'title' => 'Civil Lawyers in Chennai | High Court Advocates | ABI LAW FIRM',
    'desc'  => 'Civil, property, High Court, criminal, consumer, money recovery, contract and arbitration lawyers in Chennai. 10+ years of practice. Book a confidential consultation with ABI Law Firm.',
    'eyebrow' => 'Civil & High Court Lawyers in Chennai',
    'h1' => ['Experienced ', 'Civil, Property & High Court', ' Lawyers in Chennai'],
    'lead' => 'Get practical legal guidance from a Chennai law firm with over 10 years of courtroom experience in civil suits, property disputes, Madras High Court matters, criminal defence, consumer cases, money recovery and contract disputes.',
    'points' => ['10+ years of practice in Chennai courts', 'Madras High Court, civil, criminal and consumer cases', 'Fees explained upfront, no hidden charges'],
    'cta' => 'Book a Consultation', 'section' => 'services', 'sectionLabel' => 'See our practice areas', 'service' => '',
  ],
  'civil' => [
    'title' => 'Civil Lawyers in Chennai | Suits, Injunctions & Civil Appeals | ABI LAW FIRM',
    'desc'  => 'Civil lawyers in Chennai for civil suits, injunctions, declarations and civil appeals. 10+ years of practice. Book a confidential consultation.',
    'eyebrow' => 'Civil Lawyers in Chennai',
    'h1' => ['Civil Lawyers in Chennai – ', 'Suits, Injunctions & Civil Appeals', ''],
    'lead' => 'Civil suits, injunctions, declarations and appeals before Chennai civil courts, handled from legal notice to final order.',
    'points' => ['Filing and defending civil suits in Chennai courts', 'Injunctions to protect your rights while the case runs', 'Civil appeals and revisions'],
    'cta' => 'Discuss Your Civil Case', 'section' => 'civil', 'sectionLabel' => 'Our civil litigation services', 'service' => 'Civil Litigation',
  ],
  'property' => [
    'title' => 'Property & Land Dispute Lawyers in Chennai | Title, Partition & Possession | ABI LAW FIRM',
    'desc'  => 'Property and land dispute lawyers in Chennai: title checks, partition of family property, possession and encroachment cases. Book a confidential consultation.',
    'eyebrow' => 'Property Lawyers in Chennai',
    'h1' => ['Property & Land Dispute Lawyers in Chennai – ', 'Title, Partition & Possession', ''],
    'lead' => 'Ownership, possession, partition and ancestral property disputes, plus title checks before you buy or sell.',
    'points' => ['Title and document verification', 'Partition of ancestral and family property', 'Possession, encroachment and injunction cases'],
    'cta' => 'Resolve Your Property Dispute', 'section' => 'property', 'sectionLabel' => 'Our property services', 'service' => 'Property / Land Dispute',
  ],
  'criminal' => [
    'title' => 'Criminal & Bail Lawyers in Chennai | Anticipatory Bail, Quash & Trial Defence | ABI LAW FIRM',
    'desc'  => 'Criminal and bail lawyers in Chennai: anticipatory and regular bail, quash petitions in the Madras High Court and criminal trial defence. Call for urgent help.',
    'eyebrow' => 'Criminal & Bail Lawyers in Chennai',
    'h1' => ['Criminal & Bail Lawyers in Chennai – ', 'Anticipatory Bail, Quash & Trial Defence', ''],
    'lead' => 'Regular and anticipatory bail, quash petitions in the Madras High Court and criminal trial defence. For urgent matters, call us directly.',
    'points' => ['Anticipatory and regular bail applications', 'Quash petitions before the Madras High Court', 'Criminal complaints and trial defence'],
    'cta' => 'Get Bail Help Now', 'section' => 'criminal', 'sectionLabel' => 'Our criminal & bail services', 'service' => 'Criminal Case / Bail',
    'urgent' => true,
  ],
  'registration' => [
    'title' => 'Sale Deed, Gift & Partition Deed Drafting and Registration in Chennai | ABI LAW FIRM',
    'desc'  => 'Sale deed, gift deed, settlement, partition and release deed drafting and registration in Chennai, with a title and document check before you sign.',
    'eyebrow' => 'Deeds & Registration',
    'h1' => ['Sale Deed, Gift & Partition Deed ', 'Drafting and Registration', ' in Chennai'],
    'lead' => 'Deeds drafted correctly, your title and documents checked before you sign, and help through registration at the Sub-Registrar office.',
    'points' => ['Sale, gift, settlement, partition and release deeds', 'Title and document check before you sign', 'Help through registration at the Sub-Registrar office'],
    'cta' => 'Get Your Deed Drafted', 'section' => 'registration', 'sectionLabel' => 'Our deed & registration services', 'service' => 'Deed / Registration',
  ],
  'high-court' => [
    'title' => 'Madras High Court Advocates | Writs, Appeals & Revisions | ABI LAW FIRM',
    'desc'  => 'Madras High Court advocates for writ petitions, civil and criminal revisions, appeals and quash petitions. Office opposite the Madras High Court.',
    'eyebrow' => 'Madras High Court Advocates',
    'h1' => ['Madras High Court Advocates – ', 'Writs, Appeals & Revisions', ''],
    'lead' => 'Writ petitions, civil and criminal revisions, appeals and quash petitions, handled by our own advocates who practise before the Madras High Court.',
    'points' => ['Writ petitions', 'Civil and criminal revisions and appeals', 'Office opposite the Madras High Court'],
    'cta' => 'Talk to a High Court Advocate', 'section' => 'high-court', 'sectionLabel' => 'Our High Court services', 'service' => 'High Court Matter',
  ],
];
$svcKey = is_string($_GET['service'] ?? null) ? strtolower(trim($_GET['service'])) : '';
$PAGE = $VARIANTS[$svcKey] ?? $VARIANTS['general'];
