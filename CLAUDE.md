# Project rules (read by Claude on every team member's computer)

Three sites live in this repo. All are hosted on one Hostinger account that also hosts OTHER live sites.

| Folder | Live address | Status |
|---|---|---|
| repo root (`index.php`, `thank-you.php`, `inc/`, `assets/`, `ajax/`, `.htaccess`) | civil.abilawfirm.in | **Live, Google Ads.** Hero changes with `?service=civil|property|criminal|registration|high-court`. `index.html`/`thank-you.html` are the old version, kept only as a fallback |
| `tamilnadunrilegalservices-landing/` | https://landing.tamilnadunrilegalservices.com | **Live, Google Ads** |
| `tamilnadunrilegalservices-landing1/` | https://landing1.tamilnadunrilegalservices.com | Copy of the NRI page with optional free-text Country/Service. Leads: `~/nri-landing1-leads/` |
| `website-1/` | https://www.abilawfirm.in | **Live since 2026-12-28** (replaced the Wix site). `./deploy.sh abilawfirm` puts it in `domains/abilawfirm.in/public_html`, which also holds the separate live `civil/` folder. `./deploy.sh website-1` updates only the staging copy, https://aerial-darkgreen-llama-59.hostingersite.com. Leads: `~/website-leads/` |
| `tamilnadunrilegalservices-website/` | https://www.tamilnadunrilegalservices.com | **Live since 2026-12-28** (replaced the Wix site). Files go to `domains/tamilnadunrilegalservices.com/public_html`, which also contains the separate live `landing/` and `landing1/` folders. Leads: `~/nri-website-leads/`. Service pages come from `$SERVICES` in `inc/data.php` via one template (`services/service.php`). No fee amounts on this site |

## Golden rules
**Auto-sync:** `.claude/settings.json` pulls the latest from GitHub automatically when a Claude session starts (fast-forward only: it never overwrites local work). Still commit and push when you finish.

1. **GitHub is the single source of truth.** Pull before you start; commit and push when you finish. Never edit files directly on the server: changes made only on Hostinger get overwritten by the next deploy.
2. **Before deploying a live site, compare it with the server** (the live copy may have changes not yet in GitHub). Deploy only the folder you changed.
3. **Never delete anything on Hostinger.** The deploy scripts only upload/overwrite.
4. **Keep the sites separate.** Working on one site must not change or redeploy another.
5. **Never change DNS nameservers.** Both domains use **GoDaddy** DNS since 2026-12-28 (owner's decision); the old Wix DNS is no longer used and the Wix sites stay untouched as a backup.
   - abilawfirm.in: ns65/ns66.domaincontrol.com, GoDaddy account in the Senthilkumaran Chrome profile. `@`, `civil`, `crm`, `cases` are A records to 93.127.208.106, `www` is a CNAME to the main domain. **Keep:** `landing` (103.14.121.181, another server; the civil page loads images from it), `businessleads` (163.128.112.16), `businesslegal` (Vercel), and the Zoho email MX/TXT records.
   - tamilnadunrilegalservices.com: ns47/ns48.domaincontrol.com, GoDaddy account of the Tamil Nadu NRI Gmail. `@`, `landing`, `landing1` are A records to 93.127.208.106, `www` is a CNAME to the main domain.
6. **Never commit `.env`** (Hostinger SSH + DB passwords). Share it privately.
7. **Never deploy a page that still contains `[CONFIRM: ...]`** placeholders (check: `grep -rn CONFIRM`).
8. Don't send test enquiries through LIVE forms unless needed: they create real CRM leads. Label any test "TEST … (please delete)".

## Deploy
Mac/Linux: `./deploy.sh civil`, `./deploy.sh website-1` (staging), `./deploy.sh abilawfirm` (same files to the abilawfirm.in folder), `./deploy.sh tamilnadunrilegalservices-landing` or `./deploy.sh tamilnadunrilegalservices-website`
Windows: `powershell -ExecutionPolicy Bypass -File .\deploy.ps1 <same name>`
Hostinger blocks SSH for a few minutes after many logins in a row: wait and retry.
No local PHP: check syntax on the server with `php -l` over SSH.

## Enquiry forms
- Leads are always saved to a CSV outside the web root (`~/website-leads/`, `~/nri-leads/`), then pushed to the CRM API (`akngroups.in/api/add_lead_api.php`, live domains only).
- The CRM "Ad name" is a fixed dropdown: the value sent must match an option exactly, or it shows "Unknown". The NRI page sends `NRI`.
- Each site's settings (phone, Google Ads conversion codes, live domain) are in its `inc/config.php`.
