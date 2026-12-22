# 02 — SEO, AEO, Google Search Console & Google Analytics 4 Plan

> **Audit Date:** `2026-12-14` | **Last Updated:** `2026-12-22`  
> **Current State (`2026-12-22` — supersedes Dec 14 baseline below):** **BOTH websites hold Ahrefs Site Audit Health Score `100 / 100`** (`apexitsolutions.co` AI Discoverability `92`, `cloverlyhr.` `19/19` fixed, `90` `js//` URLs fixed; `apexmarketings.com` `0` Errors, AI Discoverability `90`, `Slow pages 5 → 0`). **81 total blogs** (`75` remediated + `6` new GCC/international guides), **12-market PPP-calibrated `/pricing/`** on both sites, and **8 native Arabic RTL (`lang="ar" dir="rtl"`) GCC hubs** (`/ar/dubai/`, `/ar/riyadh/`, `/ar/doha/`, `/ar/abu-dhabi/` ×2) with reciprocal `hreflang` all verified **33/33 HTTP 200 & 0 JSON-LD errors (`2026-12-22`)**, IndexNow `200`, and GSC indexing requested. See `06` for full ledger.

---

## 1. Verified On-Site Technical SEO & UI/UX Baseline (Already Completed)

| Check | Apex IT Solutions (`www.apexitsolutions.co`) | Apex Marketings (`apexmarketings.com`) |
|---|---|---|
| **Live Sitemap URLs** | `170 / 170` return `HTTP 200 OK` (`0` redirects/failures) | `166 / 166` return `HTTP 200 OK` (`+6` new GCC/global city hubs live `2026-12-13`!) |
| **Title / Meta Desc / H1 / Headings** | `0` off-length titles (`30–65`), `0` bad descs (`115–165`), `0` heading skips, `0` thin `<350w`, `<html lang="en">` fixed on `/blogs/` | `0` off-length titles, `0` bad descs, `0` heading skips, `0` thin `<350w` across all `166` URLs |
| **Duplicate `hreflang` / Canonical / BOMs** | `0` duplicates (94 fixed Dec 4), `0` BOMs, `0` JSON-LD syntax errors | `0` duplicates, `0` BOMs, `0` JSON-LD syntax errors |
| **Responsive Chrome DOM Audit (`248` renders)** | `0` overflows, `0` broken/distorted images, `0` header/table issues | `0` overflows, `0` broken/distorted images, `0` header/table issues *(minor: desktop portfolio titles hover-only)* |
| **AEO Crawler Readiness (`robots.txt` & `llms.txt`)** | Live `200 OK`, `max-age=300`, `OAI-SearchBot`/`PerplexityBot`/`ClaudeBot` all `200 OK` | Live `200 OK`, `max-age=300` (CDN cache cleared, city hubs added Dec 13), AI bots `200 OK` |
| **IndexNow Verification & Push** | `cf49da756f496a41a677edd82464ada2.txt` — **`170` URLs pushed `HTTP 200` (`2026-12-13`)** | `c0161f0e7d8f5774f55917b459903aa4.txt` — **`166` URLs pushed `HTTP 200` (`2026-12-13`)** |

---

## 2. Google Search Console (GSC) Audit & Action Plan

### A. Apex IT Solutions — Browser: `apexitsolutionsofficial@gmail.com` (**COMPLETED `2026-12-13`**)
- **[x] URL-Prefix Property Auto-Verified:** Added `https://www.apexitsolutions.co/` -> auto-verified via GA4 (`G-XYS7SYK939`).
- **[x] Sitemap Submitted (`Success`):** `https://www.apexitsolutions.co/sitemap.xml` parsed cleanly with **`170` discovered pages** across all 4 sub-sitemaps (`sitemap-locations.xml`: 20, `sitemap-pages.xml`: 62, `sitemap-posts.xml`: 61, `sitemap-services.xml`: 27).
- **[x] Domain Property Verified (`sc-domain:apexitsolutions.co`, `2026-12-13`):** Auto-verified via Namecheap DNS TXT (`google-site-verification=F7zgbDhj1jGLF2PY8_y9fCahABrpfbEpP0mORSwJ9t8`), unlocking full historical GSC data:
  - **Overview:** `178` web clicks | **`158` indexed pages** | `34` HTTPS (`0` Non-HTTPS) | `32` Valid Breadcrumbs (`0` Invalid) | `2` Valid Profile pages (`0` Invalid) | `0` 403 blocks.
  - **Sitemaps in Domain Property (Cleaned `2026-12-13`):** Removed duplicate non-www `https://apexitsolutions.co/sitemap.xml`; canonical `https://www.apexitsolutions.co/sitemap.xml` (`Success`, `170` pages) kept (`usman.apexitsolutions.co` untouched).
  - **Users & Permissions Verified (`2026-12-13`):** ONLY `apexitsolutionsofficial@gmail.com` (Owner) and `apexmarketingsofficial@gmail.com` (Owner), `0` unused ownership tokens.
  - **404 Remediation & Validation Started (`2026-12-13`):** Exported all `80` `Not found (404)` URLs, added remaining `301` redirects (`/services/software-development/`, `/services/seo-services/`, `/case-studies/devops/quote/`, retired client case studies) and `410 Gone` rules (`/websites/cloverly/`, `/inventory/`), verified `9/10` live, and clicked **Validate Fix (`Started: 12/13/26`)**!
  - **Priority Indexing Requested (`2026-12-13`):** Requested indexing on top 5 `Crawled - currently not indexed` URLs (`/locations/dubai/`, `/locations/saudi-arabia/`, `/locations/uk/`, `/locations/canada/`, `/services/website-development/content-management-system/`).
  - **Schema, Blog Dates, OG & Single-Hop Redirect Fixes (`2026-12-13`):** Fixed `15` location `#service` JSON-LD blocks (`ProfessionalService` -> `Service`), removed invalid `relatedLink` from `Organization` JSON-LD, added `Clutch`/`The Manifest`/`TechBehemoths` to `sameAs` + `llms.txt`, added `datePublished` + `dateModified` to all `7` remaining blog posts (**39/39 blogs now compliant**), added full OG/Twitter tags + expanded meta to `sitemap.html`/`sitemap.php`, collapsed `http://apexitsolutions.co/` to 1-hop `301`, and pushed updated URLs to IndexNow (`HTTP 200`).
- **[x] GA4 `404` Spike Root Cause Fixed (`35` Broken URLs -> `301` Redirects Live):** Diagnosed all `35` URLs causing `47` 404 views (`8.72%` of traffic) — mostly root-level blog slugs missing `/blogs/`, GCC slugs missing `/locations/`, legacy `/services/...` slugs, `/sitemaps.xml`, `/apexit/`, and `/tools/marketing-budget-calculator` — and added exact `301` redirects in `apexit/.htaccess`!

### B. Apex Marketings — Browser: `apexmarketingsofficial@gmail.com` (**COMPLETED & AUDITED `2026-12-13`**)
- **[x] Both GSC Properties Verified & Clean:** Both `sc-domain:apexmarketings.com` and `https://apexmarketings.com/` are verified with **ONLY 1 user**: `apexmarketingsofficial@gmail.com` (**Owner**, `0` unused tokens).
- **[x] Sitemap Resubmitted & 9/9 Priority URLs Requested for Indexing (`2026-12-13`):** Resubmitted `https://apexmarketings.com/sitemap.xml` (`Success`) and requested priority indexing on all **6 new GCC/Global city hubs** (`/dubai/`, `/abu-dhabi/`, `/riyadh/`, `/doha/`, `/london/`, `/new-york/`) + `/locations/`, `/services/marketing-automation/`, and `/case-studies/szk/`.
- **[x] Zero 404s / Zero 403s:** **`156` Indexed**, **`0` Not found (404)**, **`0` Blocked (403)**, `12` `Crawled - currently not indexed` (top commercial URLs requested for indexing).
- **[x] Ahrefs Webmaster Tools Audit (`DR 29`, `880` RDs, `Health Score 100`, `AI Discoverability 90`) — All Technical Warnings Fixed Live (`2026-12-13`):**
  - Tightened all **`17`** long `$seo_desc` strings (`161–165` -> `145–158` chars) + expanded `sitemap.html`/`sitemap.php` meta description (`42` -> `151` chars) and added full OG/Twitter tags (`og:*`, `twitter:*`).
  - Fixed all **`13`** location `#service` JSON-LD blocks (`ProfessionalService` -> `Service`), fixed `include/schema-org.php` (`director` -> `employee`, removed invalid `relatedLink`, added `hasMap` Google Maps CID `16775034877156165672`), updated `llms.txt` with verified `4.9★` (48 Google reviews) GBP, removed the last cross-brand LinkedIn link leak from `team/index.php`, fixed `portfolio/index.php` internal 301 link (`/case-studies/altr/`), fixed UAE table link in `locations/gcc/index.php`, collapsed `http://www.apexmarketings.com/` in `.htaccess`, and pushed updated URLs to IndexNow (`HTTP 200`).

---

## 3. Google Analytics 4 (GA4) Audit & Optimization Plan

### A. Apex IT Solutions (`apexitsolutionsofficial@gmail.com`) — Property `500384946` / `G-XYS7SYK939` (**COMPLETED `2026-12-13`**)
- **[x] Search Console Linked:** Linked `https://www.apexitsolutions.co/` -> Web Stream `11933126523` (`Date linked: Dec 13, 2026`).
- **[x] Event Data Retention Extended:** Changed `2 months` -> **`14 months`** and saved!
- **[x] Key Events Promoted:** Starred **`lead_form_submission`** and **`booking_initiated`** alongside `form_submit`, `phone_click`, `whatsapp_click`, `email_click`.
- **[x] Google Signals Enabled:** Turned **ON** (`307 of 307 regions`).
- **[x] Dec 5 `404` Traffic Spike Diagnosed & Fixed:** Extracted all `35` broken URLs (`47` views / `8.72%` traffic) and deployed `301` redirects in `apexit/.htaccess`.
- **[ ] Pending User Preference:** Confirm whether reporting currency stays `PKR (Rs)` or switches to `USD ($)`, plus office IP exclusion if desired.

### B. Apex Marketings (`apexmarketingsofficial@gmail.com`) — Property `500346888` / `G-NFX6VELY63` (**COMPLETED `2026-12-13`**)
- **[x] Access Verified Clean:** Account `364508076` / Property `500346888` / Stream `11935736134` (`G-NFX6VELY63`) — ONLY `apexmarketingsofficial@gmail.com` (`Administrator`).
- **[x] Data Retention Extended:** Event data retention upgraded **`2 months` -> `14 months`** (Saved).
- **[x] Google Signals Enabled:** Turned **ON**.
- **[x] Search Console Linked:** Created link between **`sc-domain:apexmarketings.com`** and Stream `11935736134`.
- **[x] Key Events Promoted:** Marked **`lead_form_submission`** and **`booking_initiated`** as Key Events (9 active Key Events total including `whatsapp_click`, `phone_click`, `form_submit`, `email_click`).
- **[!] Hygiene Alert for User:** A second non-Apex client web data stream is currently attached inside GA4 Property `500346888` (untouched per strict isolation rules) — move that client stream into its own separate GA4 property so Apex Marketings metrics stay 100% pure!

---

## 4. Next-Level International & GCC SEO, AEO & Analytics Upgrades

1. **[x] IndexNow Active Push COMPLETED (`2026-12-13`):** Pushed all **`170`** Apex IT URLs (`HTTP 200`) and all **`166`** Apex Marketings URLs (`HTTP 200`) to `api.indexnow.org`! Next: connect **Bing Webmaster Tools** (1-click import from GSC!).
2. **Free Ahrefs Webmaster Tools Activation:** Gmail showed `"Activate your Ahrefs account"` (`Dec 4`). Activate free Ahrefs Webmaster Tools via GSC to track DR, backlinks & GCC/US/UK rankings.
3. **Microsoft Clarity Heatmaps (Free):** Add free Clarity project scripts to both `head_shared.php` files.
4. **[x] High-Intent GCC & Global City Hubs on `apexmarketings.com` DEPLOYED (`2026-12-13`):** Built, validated (`0` SEO/JSON-LD/link errors), deployed live (`200 OK` with exact `geo.region`), and pushed to IndexNow: `/locations/dubai/` (`AE-DU`), `/locations/abu-dhabi/` (`AE-AZ`), `/locations/riyadh/` (`SA-01`), `/locations/doha/` (`QA-DA`), `/locations/london/` (`GB-LND`), `/locations/new-york/` (`US-NY`), plus updated `/locations/`, `sitemap-locations.xml`, `sitemap.xml`, and `llms.txt`!
5. **Arabic GCC Entry Strategy (`hreflang="ar"` — Optional Phase 4):** Native Arabic RTL landing hubs `/ar/saudi-arabia/` and `/ar/uae/` once approved.
6. **[x] Blog Language Tag Fixed (`2026-12-13`):** Fixed `c:\xampp\htdocs\apexit\blogs\index.php` `<html lang="zxx">` -> `<html lang="en">` live!
