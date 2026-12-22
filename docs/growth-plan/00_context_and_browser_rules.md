# 00 — Master Operational Context & Isolation Rules

> **Last Updated:** `2026-12-22` (Ahrefs 100/100 both sites, 12-market localized `/pricing/`, 8 native Arabic RTL GCC hubs, BOTH TechBehemoths Blue Verified Badges, 62 scheduled social posts live on Metricool/Publer/LinkedIn, 28 unused tabs closed — 3 clean tabs per brand browser)  
> **Scope:** Strictly `apexitsolutions.co` (**Apex IT Solutions (Pvt) Ltd**) and `apexmarketings.com` (**Apex Marketings**) ONLY.

> [!IMPORTANT]
> **Permanent Owner Directives (`2026-12-20`) — ALWAYS FOLLOW:**
> 1. **Social Media Visuals Rule:** **For posting, ALWAYS use real images and edit them** (real photography, real case-study mockups, or real live website/product/calculator screenshots edited with brand color grading and framing — NEVER publish flat vector-only slides).
> 2. **Approved Contact Across Both Brands:** Use **Usman Ahsan Pervez — Co-Founder & CTO — `+92 339 2012739`** wherever a representative/personal/WhatsApp contact is needed for **both** Apex IT Solutions and Apex Marketings (e.g., `@apexit.co` WhatsApp `+92 339 2012739` is intentional).
> 3. **Subdomain Roles:** `cloverlyhr.apexitsolutions.co` is Apex IT Solutions' **HR software portfolio website**; `usman.apexitsolutions.co` is **Usman's personal portfolio** (keep `usman/` untouched unless explicitly asked).

> [!CAUTION]
> **Strict Isolation Boundaries — Never Violate**
> 1. **Two Websites Only:** Never inspect, edit, deploy to, or alter any other hosted website or domain (`starlabs.com.pk`, `wedpk.com`, `altrgroup.com`, `rtmdispatch.com`, `rekrutify.com`, `thedarulquran.com`, `helpfoundationintl.org`, `readkhanabadosh.com`, `malikusamashafiq.com`, `artransports`, etc.).
> 2. **Chrome profiles (Claude-in-Chrome device IDs — the "Browser N" labels shuffle, use the IDs):**
>    - **Apex IT Solutions** (`apexitsolutionsofficial@gmail.com`, device `ce08f6d1-a32b-45e7-b051-92b7b0b2c9b7`) -> **Hostinger hPanel** (hosting for both sites + Titan mailboxes of apexitsolutions.co), Namecheap (apexitsolutions.co DNS), Apex IT GSC/GA4/Bing, Apex IT marketplaces, Apex IT Gmail/Gemini.
>    - **Apex Marketings** (`apexmarketingsofficial@gmail.com`, device `545fa3e4-06e4-430f-ba33-12e1a85faf60`) -> Apex Marketings GSC (URL-prefix only)/GA4/GBP/Bing, GoDaddy (apexmarketings.com registrar), AM marketplaces, AM Gmail/Gemini. Its Facebook session is a team member's personal profile with NO access to the brand pages.
>    - **USMAN** (`usman.ahsan2115@gmail.com`, device `2ec7cdc3-a1ff-452a-ac4b-2e144e2dc091`) -> **LinkedIn ONLY** (owner instruction 2026-12-17). Usman's personal LinkedIn is super-admin of both company pages. Never use this profile for anything else.
>    - Never interact with other personal Chrome profiles (`Abdul (AR Transports)`, `Aiman`, `Amna Tools`, `Ashban`, `Ayesha`, `Emaan`, etc.).
> 3. **Parallel Antigravity Session Safety:** Another Antigravity browser agent may run concurrently on this machine. Never hijack, navigate away from, or close tabs you did not create; always open new tabs inside the authenticated profile and confirm before modifying live panels.
> 4. **Protected Server Paths:** Never overwrite `private/config.php` blindly, `private/storage/`, or live-only demo/personal subdirectories (`cloverly/`, `cloverlyhr/`, `devops/`, `usman/`, `previews/`). Never commit secrets, passwords, or 2FA codes to `.md` files or Git.

---

## 1. Hosting & Server Topology (Verified `2026-12-13`)

| Item | Verified Status |
|---|---|
| **Active Hosting Plan** | **Hostinger Unlimited Web Hosting** — Expires **`2028-11-12`** (`u548800011@92.249.46.45:65002`, `in-mum-web2207.main-hosting.eu`) |
| **Old Hosting Plan** | **Hostinger Business Plan** — **Expired** (*deletes ~`2026-12-16`*). Confirmed **0** `apexitsolutions.co` or `apexmarketings.com` sites remain on it. |
| **Apex IT Solutions (`apexitsolutions.co`)** | Add-on domain on Unlimited (`created 2026-11-13`), MySQL enabled, Hostinger CDN Active (Dev mode OFF), DNS managed externally at **Namecheap** (`dns1/dns2.registrar-servers.com`). Local repo: `c:\xampp\htdocs\apexit`. Remote docroot: `/home/u548800011/domains/apexitsolutions.co/public_html`. |
| **Apex Marketings (`apexmarketings.com`)** | Main website on Unlimited (`created 2026-11-13`), Hostinger CDN Active (Dev mode OFF), DNS managed at **Hostinger** (`aurora/nebula.dns-parking.com`). Local repo: `c:\xampp\htdocs\apexmarketings`. Remote docroot: `/home/u548800011/domains/apexmarketings.com/public_html`. |
| **Security Notice in hPanel** | Both site dashboards displayed *"3 threats were detected and cleaned in the last 30 days."* The two leftover Nov 25 migration directories (`2566f68f...` and `rx-2566f68f...`) on `apexmarketings.com` were archived (`~/backups_20261213/am_migration_leftovers.tar.gz`) and cleanly deleted (`2026-12-13`). |

---

## 2. Chrome DevTools Connection Inventory (Observed `2026-12-13`)

| Chrome Profile | Signed-In Email | Connected to Our DevTools? | Services Owned Here |
|---|---|---|---|
| **Apex IT Solutions** | `apexitsolutionsofficial@gmail.com` | **YES** (Hostinger `1011280706`, Gmail, GSC, GA4 `500384946`, Ahrefs signed in) | Hostinger Unlimited hosting (both sites), Titan Email (`apexitsolutions.co`), Apex IT GSC (`sc-domain:apexitsolutions.co` & `www`), Apex IT GA4 (`G-XYS7SYK939`), Clutch, The Manifest, TechBehemoths, Ahrefs |
| **Apex Marketings** | `apexmarketingsofficial@gmail.com` | **YES — Isolated Separate Profile Window** (Gmail, GSC, GA4 `500346888`, Ahrefs `10822494` signed in; Hostinger login separate) | Apex Marketings GSC (`sc-domain:apexmarketings.com` & `apexmarketings.com`), Apex Marketings GA4 (`G-NFX6VELY63`), Ahrefs (`DR 29`), Google Business Profile, Clutch, Trustpilot, separate Hostinger account |

---

## 3. Separate Brand & Entity Identity Ledger (NAP & `sameAs` Hygiene)

> [!IMPORTANT]
> Maintain strict entity separation across Google Business Profile, directories, Schema.org JSON-LD, and footer NAPs so neither Google nor AI answer engines merge or penalize the two agencies.

| Field | Apex IT Solutions | Apex Marketings |
|---|---|---|
| **Brand / Legal Name** | Apex IT Solutions (Pvt) Ltd | Apex Marketings *(confirm exact legal status)* |
| **Canonical URL** | `https://www.apexitsolutions.co/` (www) | `https://apexmarketings.com/` (non-www) |
| **Core Positioning** | B2B Custom Software, Web/Mobile Apps, AWS/Kubernetes DevOps, 3D Animation | Full-Funnel Digital Marketing, International/GCC SEO & AEO, Google & Meta Ads, CRO |
| **Work model (2026-12-17)** | **Fully remote team (offices exist, team works remotely — owner correction 2026-12-17).** Public city: Rawalpindi, Punjab, Pakistan. No street/suite on listings unless the owner asks; don't write "no walk-in office". Calls on Google Meet / Zoom / WhatsApp; in-person kickoffs at the CLIENT's office in Rawalpindi/Islamabad. | Same — remote-first, HQ city Rawalpindi only |
| **Leadership** | Hamza Khan — Founder & CEO · **Usman Ahsan Pervez — Co-Founder & CTO** (`usman@apexitsolutions.co`, `https://usman.apexitsolutions.co/`) | Usman Ahsan Pervez — Co-Founder & CTO (shared across both brands); Hamza Khan shared founder `@id` |
| **Address / NAP** | `Rawalpindi, Punjab, Pakistan` (remote-first HQ). ~~426-A Haider Plaza~~ RETIRED 2026-12-17 | `Rawalpindi, Punjab, Pakistan` (remote-first HQ). ~~426-B Haider Plaza~~ RETIRED 2026-12-17 |
| **Phone / WhatsApp** | `+92 309 5273505` | `+92 339 2012739` |
| **Primary Public Email** | `info@apexitsolutions.co` (+ `jobs@apexitsolutions.co`) | `info@apexmarketings.com` |
| **Form Sender Email** | `no-reply@apexitsolutions.co` | `no-reply@apexmarketings.com` |
| **GA4 Measurement ID** | `G-XYS7SYK939` (Property `500384946`, Stream `11933126523`, Account `364555424` — ONLY `apexitsolutionsofficial@gmail.com`) | `G-NFX6VELY63` (Property `500346888`, Stream `11935736134`, Account `364508076` — ONLY `apexmarketingsofficial@gmail.com`; *note: 1 non-Apex client stream also attached to `500346888`, untouched — recommend separating*) |
| **IndexNow Key File** | `cf49da756f496a41a677edd82464ada2.txt` (`200 OK`, 170 URLs pushed) | `c0161f0e7d8f5774f55917b459903aa4.txt` (`200 OK`, 166 URLs pushed) |
| **LinkedIn Company Page** | `linkedin.com/company/apex-itsolutions-pvt-ltd` (id `95180287`, ~3,236 followers, Remote workplace, Rawalpindi HQ only) | `linkedin.com/company/apexmarketings` (id `145605702`, created 2026-12-17, cover + logo set, 0 followers — invite connections) |
| **Existing Profiles Discovered** | LinkedIn (`apex-itsolutions-pvt-ltd`), **Clutch (`5.0/5.0`, 4 reviews — linked in `sameAs` + `llms.txt`)**, **The Manifest (linked)**, **TechBehemoths (linked)**, **TopDevelopers (submitted `2026-12-13`, FREE)**, Trustpilot (`apexitsolutions.co`), FB, IG (`@apexit.co`), YT (`@apexitsolutionsofficial`) | **Google Business Profile (Active, `4.9★` / `48` Google reviews, `https://www.google.com/maps?cid=16775034877156165672` — `hasMap` & `llms.txt` live!; *NAP fix needed: phone `0309 5273505` -> `+92 339 2012739` & `Office 426` -> `426-B`*)**, **TechBehemoths (submitted `2026-12-13`, ID `105929`)**, **TopDevelopers (submitted)**, **SelectedFirms (submitted)**, **Sortlist (created & verified)**, FB, IG (`@apexmarketings`), YT. **Remaining gaps:** Trustpilot (`404`), Clutch (`404`), GoodFirms/DesignRush (need `info@apexmarketings.com` unlocked), Crunchbase, G2. *(LinkedIn page DONE 2026-12-17.)* |

---

## 4. Document Index (Multi-File Markdown Knowledge Base)

- `00_context_and_browser_rules.md` *(this file)* — Hosting, browser isolation, brand entity ledger.
- `01_emails_dns_security_remediation.md` — Urgent email/DNS forensics, abuse-complaint root cause, Turnstile anti-spam fix.
- `02_seo_aeo_gsc_ga4_plan.md` — Complete technical SEO, AEO, GSC, GA4, Bing/IndexNow, Clarity & GCC content plan.
- `03_marketplaces_backlinks_entity_roadmap.md` — 30+ B2B marketplaces, directories, GCC listings, backlinks & AEO citation roadmap.
- `04_master_execution_plan_and_questions.md` — Phased rollout order + exact remaining unblock items.
- `05_marketplace_profile_kit.md` — Standardized NAP, bios, service splits, official logo paths (`apex_it_logo_square_512.png` / `apex_marketings_logo1.png`), and CTO rep (`Usman Ahsan Pervez`).
- `06_live_execution_ledger_and_backlink_tracker.md` — Master live tracker of every completed deploy, GSC/GA4 change, marketplace submission, dashboard URL, public URL, and remaining queue across both brands.
- `07_ai_email_assistant_workflow.md` — info@ → Gmail forwarding, Send-mail-as, Gmail INFO labels/filters, Gemini-app reply workflow, optional Apps Script tier.
- `08_social_media_and_remote_first.md` — Remote-first messaging rules, social account inventory, Dec 18–30 LinkedIn campaign (scheduled), image generator, what's blocked on the owner.
- `09_handoff_prompt_for_new_ai.md` — Paste-ready, very detailed onboarding prompt for any new AI agent taking over this project.

> **2026-12-17 late additions:** New Apex IT logo is live (see doc 08 §10). USMAN LinkedIn session can expire; re-sign-in via the Google account chooser (usman.ahsan2115@gmail.com), no password typing. Never post reviews from client browser profiles (e.g. the Pak Gusu Chrome profile); use `apexsocialmedia/campaigns/2026-12-remote-first/REVIEW_REQUESTS.md` instead. Final pass: SelectedFirms AIT submitted, Agency Spotter both brands completed (AIT phone = +92 309 5273505), GoodFirms + DesignRush prefilled for owner password, Clutch AM still stuck (doc 08 §11).
