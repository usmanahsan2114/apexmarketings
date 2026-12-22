# 04 — Master Execution Plan & Confirmation Questions

> **Last Updated:** `2026-12-22`

> [!IMPORTANT]
> **Current Master Status — 2026-12-22 (supersedes older Dec 14–19 plans below)**
> - **100% DONE & VERIFIED LIVE:**
>   - **Technical SEO & AEO:** **BOTH sites at Ahrefs Health Score `100 / 100`** (`apexitsolutions.co` AI Discoverability `92`, `cloverlyhr.` `19/19` fixed, `90` `js//` URLs fixed; `apexmarketings.com` `0` Errors, AI Discoverability `90`, `Slow pages 5 → 0`). **33/33 live URL audit CLEAN (`2026-12-22`)** (`0` HTTP/JSON-LD/meta/RTL/old-address issues).
>   - **Global & GCC Revenue Engine:** **12-market localized `/pricing/`** on both sites (PKR locally; USD/AED/SAR/QAR/KWD/OMR/BHD/GBP/EUR/CAD/AUD globally), **81 total blogs** (`75` fixed + `6` new GCC/international pillars), and **8 native Arabic RTL (`lang="ar" dir="rtl"`) GCC hubs** (`/ar/dubai/`, `/ar/riyadh/`, `/ar/doha/`, `/ar/abu-dhabi/` ×2) with reciprocal `hreflang`, IndexNow `200`, and **all 16 priority URLs GSC-requested**.
>   - **Directories & Trust:** **BOTH brands hold FREE TechBehemoths Blue Verified Badge + Priority Ranking**; **Clutch (BOTH)** updated + portfolios published; **GoodFirms (BOTH)** live & verified (`66%`); **Trustpilot AM** claimed + gold logo live; **YouTube AIT** new dark banner + blue avatar published; **Instagram (BOTH)** cleaned; **AM GBP** Dec 25 set to Closed; **SelectedFirms AM**, **TopDevelopers (BOTH)**, **DesignRush (BOTH)**, and **Sortlist AM (`57%`)** updated with retired street addresses removed.
>   - **Social Media (62 Scheduled Posts Live):** **36/36** real-image Instagram posts (`Jan 4 – Feb 12, 2027` — 6 full weeks) scheduled on Metricool Free (`18` `@apexit.co` + `18` `@apexmarketings`, `autoPublish: true`), **10/10** AM GBP posts (`Jan 4–20, 2027`) scheduled on Publer Free, **16/16** LinkedIn posts (`Dec 18–30, 2026`) running, all `36/36` PNGs hosted live (`HTTP 200`) + 6 bulk CSVs ready.
>   - **Git & Security:** SSH malware scan `100%` clean (`0` webshells/rogue PHP); BOTH repos pushed cleanly to GitHub (`origin/master`, `0` secrets); 11 prior leads/applicants replied; idle AIT POP3 removed.
> - **Remaining Owner-Only Actions (`2026-12-22`):**
>   1. **Check Hot Dec 21–22 Inbound Leads:** Sortlist AIT Opportunity **`#2248413`** (Dec 21, `apexitsolutionsofficial@gmail.com`), AM Promotions inquiry **`Azaa <azaa@walshkon.onmicrosoft.com>`** (*Digital News Channel Development & Management*, Dec 22 — verify authenticity before clicking links), and `Vivek Gowda / utobo` (`growth@utobo.com`, Dec 21).
>   2. **Connect LinkedIn & Facebook on Publer (2 clicks, FREE):** Connect LinkedIn Company Page + Facebook Page inside each brand's Publer workspace so agent can auto-schedule Jan–Feb LinkedIn & FB via external URL.
>   3. **Send Client Review Kit (`REVIEW_REQUESTS.md`):** Ask 3–5 happy clients for verified Clutch AM, Trustpilot AM, and GoodFirms reviews (#1 ranking multiplier now that on-page SEO is `100/100`).
>   4. **Hostinger hPanel Security (`hpanel.hostinger.com`):** Rotate AM `no-reply@apexmarketings.com` SMTP password (update live `private/config.php`); back up & delete `usmanahsan@apexitsolutions.co` (14 MB); confirm client renewals (`artransportations.com` Dec 27, `helpfoundationintl.org`, `altrgroup.com`).
>   5. **After Dec 27:** Tighten DMARC (`p=none` → `p=quarantine`) on both domains, remove AM POP3 once sync completes (`label:INFO` at `94` convs as of Dec 22), wire DesignRush/Agency Spotter approvals into `sameAs` + `llms.txt`, and optionally add free Cloudflare Turnstile keys.

> [!IMPORTANT]
> **Plan v3 — 2026-12-17 late (re-research done; supersedes older plans below)**
>
> **Research result (re-audit of everything):** both sites crawl clean (AIT 170 sitemap URLs, AM 166: all 200, one H1, titles/descriptions in range, canonical + JSON-LD present; the 12 AIT descriptions that were over 160 chars are fixed and live). Directory state is in doc 06. Remote wording corrected by the owner: **offices still exist, the teams work fully remotely** ("fully remote team, based in Rawalpindi"); stop writing "no walk-in office".
>
> **Done in this pass:** DesignRush AIT + AM submitted; GoodFirms AM submitted (4 steps, 64% profile); SelectedFirms AIT submitted; Agency Spotter AIT/AM completed; AIT meta fixes deployed; new Apex IT logo on the website + LinkedIn + Agency Spotter + DesignRush + SelectedFirms; review-request WhatsApp kit; PDF report `Apex_Growth_Report_Dec2026.pdf` rebuilt (Dec 4–17).
>
> **Next, agent (no owner needed):**
> 1. When any of SelectedFirms AIT, Agency Spotter ×2, DesignRush ×2, GoodFirms ×2, Clutch AM goes public → add to `sameAs` + `llms.txt` (safe deploy, IndexNow).
> 2. GoodFirms AIT listing (after the owner's signup) + 3 portfolio items on GoodFirms AM.
> 3. Re-render the 8 AIT LinkedIn posts with the new logo before they publish (Dec 18–30) if the owner wants a swap; otherwise keep.
> 4. January content batch (doc 08 §5) using `render.py`.
> 5. Weekly: GSC coverage + Bing + Ahrefs check; crawl script on both sites.
>
> **Update 2026-12-19:** **5 newly approved DR 75–90+ directory profiles verified LIVE (`200 OK`) and deployed into `sameAs` + `llms.txt`:** Clutch AM (`clutch.co/profile/apex-marketings`), The Manifest AM (`themanifest.com/company/apex-marketings`), GoodFirms AM (`goodfirms.co/company/apex-marketings`), TechBehemoths AM (`techbehemoths.com/company/apex-marketings`), and GoodFirms AIT (`goodfirms.co/company/apex-it-solutions-pvt-ltd`). Fixed final `11` array-type `Service` schemas across both sites (0 Schema.org validation errors). Verified `AM_SEND_OK` live SMTP, Ahrefs Dec 18 Health `100` (`0` errors, warnings `39->20`), AIT GSC indexed `158->161` (`404` validation in progress, `0` failed), and Dec 19 POP3 fetch status (`AIT` ready for cleanup; verify `AM` message count vs ~586 Titan first).
>
> **Update late 2026-12-17:** GoodFirms AIT submitted; X profiles of both brands updated (header, logo, bio, location); **Clutch AM onboarding completed (under review)**.
>
> **Next, owner (each a few minutes; tabs are open in each brand browser):** upload new logo/banners to FB/IG/YouTube; fix old addresses on SelectedFirms AM, Sortlist AM, TechBehemoths, TopDevelopers, Trustpilot; confirm deleting `usmanahsan@`; GBP address decision; DMARC → quarantine after Dec 27; settle AM pricing; reply to the 4 open AM leads; send the review-request WhatsApps.


> [!IMPORTANT]
> **Owner action list as of 2026-12-17 (supersedes section 2 below):**
> 1. **Titan:** finish creating `usman@apexitsolutions.co` in hPanel (set the password yourself). Confirm whether `usmanahsan@` (14 MB) mail must be kept; then it can be deleted.
> 2. **Meta:** log into Facebook (Apex IT browser and Apex Marketings browser) with the account that admins each brand's Page, so FB/IG posts can be scheduled in Meta Business Suite. The AM browser is currently logged in as a team member's personal profile with no Page access.
> 3. **YouTube:** allow `studio.youtube.com` in the Claude in Chrome extension site permissions.
> 4. **New accounts (X, Threads, Pinterest, TikTok):** decide which you want; Claude fills the forms, you type passwords + verification codes.
> 5. **LinkedIn (Apex Marketings):** invite connections to follow the new page (50 credits/month) before Dec 18 13:00 PKT so the launch post has an audience.
> 6. **GBP (Apex Marketings):** decide whether to hide the street address (service-area business). Reversible, but can trigger re-verification.
> 7. **Directories:** update address → `Rawalpindi, Pakistan` (remote) on Clutch, TechBehemoths, TopDevelopers, SelectedFirms, Sortlist, Agency Spotter, Trustpilot (most need your 2FA/login).
> 8. **Gmail (~Dec 19):** rename the POP import label to `INFO/Old Titan Mail`, check Titan counts (AIT ~228, AM ~586), remove the POP entries; delete the "Re: Apex mail check…" test drafts.
> 9. **Security:** rotate the AM `no-reply@` password (it leaked on GitHub earlier); DMARC → `p=quarantine` after ~Dec 27.
> 10. **Git:** nothing from Nov–Dec is committed yet (apexit last commit `a93ef4a`). Ask Claude to commit when you're ready.

> **Status (`2026-12-14`):** **Phases 1–3 ~99% COMPLETED LIVE across BOTH sites, and Phase 4 Marketplace Blitz has already delivered `7` brand-new FREE listings (`2` already LIVE `200 OK` & wired into `sameAs` + `llms.txt` on Sortlist for BOTH brands + `5` submitted under review across TechBehemoths, TopDevelopers x2, SelectedFirms, and Agency Spotter) + Bing Webmaster Tools LIVE for Apex Marketings!**

---

## 1. Phased Execution Roadmap

```mermaid
flowchart LR
    P1["Phase 1: Emails, DNS & Anti-Spam<br/>(URGENT — Stop Abuse & Fix Inbox)"] --> P2["Phase 2: GSC, GA4, Bing & Clarity<br/>(Both Isolated Chrome Profiles)"]
    P2 --> P3["Phase 3: On-Site SEO/AEO Polish<br/>(Turnstile, lang fix, AM City Pages)"]
    P3 --> P4["Phase 4: Tier 1 & 2 Marketplaces<br/>(Backlinks + Separate Brand Profiles)"]
    P4 --> P5["Phase 5: Schema sameAs Loop,<br/>Reviews & Ahrefs Monitoring"]
```

### Phase 1 — Urgent Email, DNS & Anti-Spam Remediation
- **[x] Deployed anti-spam time-trap (`_apex_ts`), precision spam content filter, autoresponder abuse shield, and Turnstile-ready verifier** live across both sites (`2026-12-13`).
- **[x] Verified Hostinger & Titan abuse status:** Titan Request `1471112` confirmed `apexmarketings.com` **activated successfully**; Hostinger confirmed `apexmarketings.com` is eligible for **`Free Business Email` (`Rs. 0.00/mo`)** under Unlimited.
- **[x] Added & Verified all 3 Namecheap TXT records (`apexitsolutions.co`, `2026-12-13`):**
  - `titan3._domainkey` -> **Titan DKIM `VERIFIED`** (`"Your email reputation is good."` as of `18:02 GMT+5`).
  - `_dmarc` -> `v=DMARC1; p=none; rua=mailto:info@apexitsolutions.co` live on `8.8.8.8`.
  - `@` `google-site-verification=F7zgbDhj...` -> **`sc-domain:apexitsolutions.co` Domain property auto-verified** (`158` indexed pages, `80` 404s & `43` crawled-not-indexed unlocked for cleanup!).
- **[x] Apex IT Solutions SMTP 100% VERIFIED LIVE (`2026-12-13`):** Reset `no-reply@apexitsolutions.co` password in Titan, enabled Titan third-party app access, synced remote `private/config.php`, verified **`auth: true`** and **live test email delivered** to `info@apexitsolutions.co`.
- **[x] Deleted leftover Nov 25 migration directories (`2566f68f...` / `rx-2566f68f...`)** on `apexmarketings.com` (archived first to `~/backups_20261213/am_migration_leftovers.tar.gz`).
- **[x] Restored `apexmarketings.com` MX (`mx1/mx2.titan.email`), SPF, and `_dmarc` DNS live on `8.8.8.8`** (`2026-12-13`) and verified **`no-reply@apexmarketings.com` authenticates (`auth: true`)** on Titan (owned under separate `apexmarketingsofficial@gmail.com` Hostinger account; only needs Domain Verification button clicked + DKIM TXT added to clear `554 5.7.1`).
- **[ ] Optional:** Add free Cloudflare Turnstile Site/Secret keys in both `private/config.php` files to safely re-enable form autoresponders.

### Phase 2 — Google Search Console, GA4, Bing & Ahrefs
- **[x] Apex IT Solutions (`apexitsolutionsofficial@gmail.com` — ALL DONE except 2FA-gated Ahrefs/Bing):**
  - Verified both `https://www.apexitsolutions.co/` and `sc-domain:apexitsolutions.co`; audited Users (clean), removed duplicate non-www sitemap, fixed all remaining `404`/`410` URLs, started GSC **Validate Fix (`12/13/26`)**, and requested indexing on 5 GCC/service hubs.
  - Audited GA4 (`G-XYS7SYK939`, Property `500384946` — ONLY `apexitsolutionsofficial@gmail.com`), linked GSC, extended retention `2m -> 14m`, enabled Google Signals, promoted Key Events.
- **[x] Apex Marketings (`apexmarketingsofficial@gmail.com` — ALL DONE `2026-12-13`):**
  - Verified both `sc-domain:apexmarketings.com` and `https://apexmarketings.com/` (clean: ONLY `apexmarketingsofficial@gmail.com`; `156` indexed, `0` 404s, `0` 403s).
  - Optimized GA4 (`G-NFX6VELY63`, Property `500346888`, Stream `11935736134`): extended retention `2m -> 14m`, enabled Google Signals, linked `sc-domain:apexmarketings.com`, promoted `lead_form_submission` & `booking_initiated` as Key Events. *(Flagged 1 non-Apex client stream inside `500346888` for user separation.)*
  - Audited Ahrefs (`DR 29`, `880` RDs, `Health Score 100`, `AI Discoverability 90`) and fixed all `17` long meta descriptions, `sitemap.html` meta, `28` location `Service` schemas across both sites, `198` `schema-org.php` validation warnings, `portfolio` 301 link, and single-hop `.htaccess` canonical redirects!
- **[x] Pushed all `336` URLs (`170` AI + `166` AM) to IndexNow (`HTTP 200`)** and injected Apex IT's live **Clutch (`5.0/5.0`), The Manifest, and TechBehemoths** profiles into `head_shared.php` `sameAs` + `llms.txt`!

### Phase 3 — Targeted On-Site SEO, AEO & CRO Upgrades
- **[x] Fixed `apexit/blogs/index.php` `<html lang="zxx">` -> `<html lang="en">`** live.
- **[x] Built, validated & deployed 6 high-intent GCC & Global city hubs on `apexmarketings.com`** (`/locations/dubai/`, `/locations/abu-dhabi/`, `/locations/riyadh/`, `/locations/doha/`, `/locations/london/`, `/locations/new-york/`) with exact `geo.region`, AED/SAR/QAR/GBP/USD pricing, and updated sitemaps + `llms.txt` (`166` live URLs).
- **[ ] Optional (on approval):** Native Arabic RTL GCC landing hubs (`/ar/saudi-arabia/`, `/ar/uae/`) + Microsoft Clarity scripts.

### Phase 4 — Marketplace & Directory Blitz (In Progress `2026-12-13` -> `2026-12-14`)
1. **[x] Prepared Master Agency Profile Kit (`05_marketplace_profile_kit.md`)** with official user logos (`apex_it_logo_square_512.png`, `apex_marketings_logo1.png`), `Usman Ahsan Pervez (CTO)`, and strictly separate NAPs (`426-A` vs `426-B`).
2. **Apex Marketings (`apexmarketingsofficial@gmail.com`):**
   - **[x] 1 LIVE (`200 OK`) + 4 Submitted FREE Tier 1/2 Marketplaces (`2026-12-13`–`14`):** **Sortlist (`LIVE 200 OK` — wired into `sameAs` + `llms.txt`!)**, **TechBehemoths** (ID `105929`), **TopDevelopers**, **SelectedFirms**, **Agency Spotter** (`https://www.agencyspotter.com/apex-marketings` — upload logo/featured image to finalize approval).
   - **[x] Bing Webmaster Tools LIVE (`2026-12-14`)** — imported ONLY `https://apexmarketings.com/`, `sitemap.xml` `Success`, `0` errors!
   - **[x] Fresh Ahrefs Site Audit Crawl Started (`2026-12-14`)** + live GBP (`4.9★` / `48` Google reviews) wired into `schema-org.php` (`hasMap`) & `llms.txt`!
   - **[ ] Remaining:** Inspect `2026-12-14` GSC 404 alert emails on `apexmarketings.com`, upload Agency Spotter logo/featured image, GoodFirms & DesignRush (once `info@apexmarketings.com` Titan verification clears), Trustpilot (`404`), Clutch (`404`), dedicated LinkedIn Company Page, Crunchbase, G2, Bing Places, Apple Business Connect, plus GBP NAP update (`+92 339 2012739` / `Office 426-B`).
3. **Apex IT Solutions (`apexitsolutionsofficial@gmail.com` / `info@apexitsolutions.co`):**
   - **[x] 4 LIVE High-Authority Profiles Wired into `sameAs` + `llms.txt`:** **Clutch (`5.0/5.0`, 4 reviews)**, **The Manifest**, **TechBehemoths**, and **Sortlist (`LIVE 200 OK`, `2026-12-14`!)**.
   - **[x] Submitted TopDevelopers FREE listing (`2026-12-13`)** with official 512×512 logo & social links *(AppFutura merged into Clutch; SoftwareWorld skipped due to \$99 fee; SelectedFirms ready at reCAPTCHA gate)*.
   - **[ ] Next Autonomous Wave:** **Agency Spotter** (free!), **GoodFirms & DesignRush** (via working `info@apexitsolutions.co`), **Crunchbase, G2, GitHub Org, Behance, Dribbble**.
   - **[ ] Waiting on User 2FA (`apexitsolutionsofficial@gmail.com`):** Ahrefs Webmaster Tools (`apexitsolutions.co` import), Bing Webmaster Tools, Clutch dashboard update, TechBehemoths login to clear `"LAST ONLINE: OVER A YEAR AGO"` badge.

### Phase 5 — `sameAs` Entity Loop, Verified Reviews & Ongoing Tracking (Week 2+)
1. Inject all verified Tier 1 & Tier 2 profile URLs into `Organization.sameAs` JSON-LD and `llms.txt` on both sites, and re-deploy cleanly.
2. Send a structured 3-minute **Client Review Outreach Sequence** (Clutch + GBP + Trustpilot) to verified delivered clients (`SZK UAE`, `ATSLCO KSA`, `Homesware UK`, `678RidJunk USA`, `Delivrex USA`, `Pak Gusu`, `ALTR`, `Fatima Home Decor`).
3. Keep all 7 `.md` files (`00`–`06`) updated after every completed milestone across both workspaces (`apexit/docs/growth-plan/` and `apexmarketings/docs/growth-plan/`).

---

## 2. Short Action List Waiting on You (Do Whenever Convenient — Does NOT Block Autonomous Work!)

1. **Clear `apexmarketings.com` Titan Domain Verification (2 mins — Hostinger Live Support):** Paste the pre-written message in `01_emails_dns_security_remediation.md` into Hostinger Support inside `apexitsolutionsofficial@gmail.com`'s hPanel (`hostingId: 62847800`) to clear `ERR_DOMAIN_ALREADY_IN_USE` / `554 Domain Verification pending` (all 4 DNS records — MX, SPF, `titan1._domainkey` DKIM, `_dmarc` — are already live on `8.8.8.8`). This also unlocks `info@apexmarketings.com` for GoodFirms, DesignRush, and Trustpilot!
2. **Approve `apexitsolutionsofficial@gmail.com` Google 2FA (Whenever Ready):** Unlocks Ahrefs Webmaster Tools (`apexitsolutions.co`), Bing Webmaster Tools, Clutch dashboard edits, and TechBehemoths login (removes `"RESPONSE UNLIKELY"` badge).
3. **Quick Hygiene Updates:**
   - **Apex Marketings GBP:** Update phone `0309 5273505` -> `+92 339 2012739` and address `Office no 426` -> `Office 426-B`.
   - **Apex Marketings GA4 (`500346888`):** Separate the non-Apex client web stream out of Property `500346888` into its own GA4 property.
   - **Cloudflare Turnstile (Optional Free):** Provide free Turnstile Site/Secret keys when ready to re-enable website form autoresponders safely.
