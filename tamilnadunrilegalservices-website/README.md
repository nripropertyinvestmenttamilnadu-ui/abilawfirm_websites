# tamilnadunrilegalservices-website: new www.tamilnadunrilegalservices.com

The new main website for Tamil Nadu NRI Legal Services (replaces the Wix site at launch).
Built from a review of the old Wix site and two NRI competitors (legalprime.in, nrilegalservices.com):
services organised by the NRI's problem, a remote-first process (video consultation, power of attorney,
WhatsApp updates), a time-zone helper, quick answers with author/review date on every service page,
and 301 redirects from every old Wix URL.

| Path | What it is |
|---|---|
| `inc/config.php` | Phone, email, address, hours, Google Ads IDs, `REVIEWED_ON` date. **Change contact details here.** |
| `inc/data.php` | The 23 services in 4 groups (situations, what we handle, documents, quick answer, FAQs), step-by-step timelines ($SERVICE_STEPS), general FAQs, reviews, form options |
| `inc/layout.php` | Header, menu, footer and shared blocks (form, FAQ, steps, reviews, time-zone box) |
| `services/service.php` | One template for every `/services/<slug>` page (routed in `.htaccess`) |
| `index.php`, `how-it-works.php`, `about.php`, `contact.php` | Main pages |
| `ajax/contact-enquiry.php` | Enquiry handler: CSV in `~/nri-website-leads/`, CRM push on the live domain only (source `Website`, ad name `NRI`) |
| `assets/js/site.js` | Same script as the NRI landing page (forms, call/WhatsApp conversions) + time-zone helper |

Rules: no fee amounts anywhere; colours Black + Yellow + White, matching the NRI landing page (CSS variables in the last block of `assets/css/site.css`).
To add a service: add it to `$SERVICES` (and `$PRESELECT` in `services/service.php`); its page, menu link,
footer link and sitemap entry appear automatically.

Before launch: the advocate should review the service texts and quick answers, then update `REVIEWED_ON`.
DNS for the main domain is on Wix; never change nameservers (see CLAUDE.md).

Colours: Black & Yellow, matching the NRI landing page (chosen 2026-12-28; replaces Navy & Gold).
