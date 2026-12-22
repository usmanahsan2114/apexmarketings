# 08 — Social Media, Remote-First Messaging & Campaigns (Dec 2026 – Feb 2027)

> **Last Updated:** `2026-12-22`
> **Applies to:** Apex IT Solutions (`www.apexitsolutions.co`) and Apex Marketings (`apexmarketings.com`). Keep the brands separate on every channel. Never cross-post one brand's content from the other brand's account.

> [!IMPORTANT]
> **Current Social Media & Scheduling State (`2026-12-22` — supersedes Dec 17 items below):**
> - **Permanent Visual Rule (`2026-12-20`):** Always use **real edited photography or real live product/website screenshots** — never flat vector-only slides.
> - **6-Week (>1 Month) Real-Image Engine Live (`C:\xampp\htdocs\apexsocialmedia\campaigns\2027-01-gcc-growth\`):** **36 posts** (`18` AIT `ait09`–`ait26` + `18` AM `am09`–`am26`, `Jan 4 – Feb 12, 2027`) rendered at `1080×1350`, hosted live on each brand's own domain (`apexitsolutions.co/img/social/2027-q1/` & `apexmarketings.com/assets/img/social/2027-q1/`, verified `36/36 HTTP 200 image/png`), and exported into 6 brand-isolated Metricool/Publer/Universal bulk CSVs (`csv/`).
> - **62 Scheduled Posts Live Across Channels:**
>   - **Instagram BOTH (`@apexit.co` & `@apexmarketings`) on Metricool Free:** **`36 / 36` posts** (`18` AIT `Jan 4–Feb 10` at `10:00` PKT + `18` AM `Jan 4–Feb 12` at `13:00` PKT, `autoPublish: true`, `PENDING`).
>   - **Google Business Profile (`Apex Marketings`) on Publer Free:** **`10 / 10` posts** (`am09`–`am18`, `Jan 4–Jan 20` at `13:00` PKT with `Learn more` CTAs; rolling 10-slot Free cap).
>   - **LinkedIn BOTH (`95180287` & `145605702`):** **`16 / 16` posts** (`Dec 18–30, 2026`) running. To auto-schedule Jan–Feb LinkedIn & Facebook via Publer's native external-URL media uploader, connect LinkedIn Company Page + Facebook Page inside each brand's open Publer workspace (`2` free slots open each).
> - **Profile Cleanups Completed (`2026-12-19`–`20`):** Instagram (`@apexit.co` & `@apexmarketings`) street addresses removed; YouTube Studio AIT (`UCreYVs4ptQgbPPTATK8ZZWg`) new dark banner + blue-arrow avatar + remote-first bio published; AM GBP Dec 25 holiday hours set to Closed; X `@apexitsol` active (intentional move from `@pakgusu`).

---

## 1. Remote-first: how we describe it (owner instruction 2026-12-17)

Both companies are now 100% remote. The owner asked for this to be presented as a strength, not a downgrade.

**Correction from the owner (2026-12-17 late):** the offices of both companies still exist; the teams simply work fully remotely now. Preferred line: "fully remote team, based in Rawalpindi, Pakistan". Don't claim there is no office and don't write "no walk-in office" in new copy. Street addresses still stay off public listings unless the owner asks for them. Directory forms that demand a postcode get `46000` (city-level).

**Use:**
- "remote-first team, headquartered in Rawalpindi, Pakistan"
- "our team works from across Pakistan" / "with hours that overlap the GCC, UK, US (and Canada for Apex IT)"
- "calls on Google Meet, Zoom or WhatsApp"
- "if you're in Rawalpindi or Islamabad, we'll come to your office for a kickoff"
- "a remote team runs lean, and that shows in our rates" (not "no office overhead": the offices still exist)
- "one accountable lead per project/account, demos every two weeks, written updates, a shared board"

**Never use:**
- Any street address, suite (`426-A`, `426-B`), Haider Plaza, Range Road, Afshan Colony, postal code `46000`
- "visit our office", "walk-in", "visitor parking", "our office in …"
- "we closed our office" or anything that frames the change as a cutback

**Wording fix deployed 2026-12-17 late:** "no walk-in office" / "no office to visit" removed from both `llms.txt`, AIT + AM `/locations/rawalpindi/` and AM `/process/` (now: office exists, team works fully remotely, client meetings on video or at the client's office). Backups `~/apex-deploy-20261217/{ait,am}-office-wording-before.tar.gz`; JSON-LD valid, IndexNow 200. GCC pages' "we have no office in Kuwait/Qatar/…" lines are true and stay.

**Where it's already applied (deployed 2026-12-17, 51 files):** footers, contact pages, homepage FAQ, team/about pages, `llms.txt`, Organization/LocalBusiness JSON-LD (street + postal removed), Rawalpindi/Islamabad/Karachi/Lahore location pages, ~25 apexit service pages, AM process FAQ, LinkedIn pages. Script used: scratchpad `remote_apply.py` (one-off; the edits are in the repos now).

**Done off-site (2026-12-17):** Agency Spotter AM (location + featured image), both LinkedIn pages.

**Still to update off-site (owner login needed):** GBP (AM, owner decision), Clutch, TechBehemoths, TopDevelopers, SelectedFirms AM (live, still shows `426-B, Haider Plaza, Range Road`), Sortlist AM (public page shows `Range Road`), Trustpilot, Facebook/Instagram bios.

---

## 2. Leadership identity (use exactly)

| Person | Title | Contact (only where needed) |
|---|---|---|
| Hamza Khan | Founder & CEO (Apex IT Solutions) | — |
| **Usman Ahsan Pervez** | **Co-Founder & CTO** (both brands) | `usman@apexitsolutions.co` · `https://usman.apexitsolutions.co/` · `+92 339 2012739` |

Schema `@id`s: `https://www.apexitsolutions.co/#hamza-khan`, `https://www.apexitsolutions.co/#usman-ahsan` (shared by both sites; sister companies, shared founders, no `parentOrganization`).

---

## 3. Social account inventory

| Channel | Apex IT Solutions | Apex Marketings | Who can manage it |
|---|---|---|---|
| **LinkedIn page** | `linkedin.com/company/apex-itsolutions-pvt-ltd` (admin id `95180287`, ~3.2k followers) | `linkedin.com/company/apexmarketings` (admin id `145605702`, new, 0 followers) | USMAN Chrome profile (Usman's personal LinkedIn is admin of both) |
| **Facebook page** | `facebook.com/profile.php?id=61563293745322` | `facebook.com/profile.php?id=100093508323539` | **Owner login needed** in each brand's browser. AIT browser: not logged in. AM browser: logged in as a team member's personal profile with no Page access |
| **Instagram** | `@apexit.co` | `@apexmarketings` | Via Meta Business Suite once FB access is sorted |
| **YouTube** | `@apexitsolutionsofficial` | one video linked on site (no channel handle confirmed) | Claude extension blocks `studio.youtube.com` until the owner allows it |
| **X / Threads / Pinterest / TikTok** | none found | none found | Optional. Claude can fill signup forms in the brand browser; owner types passwords and codes |
| **Google Business Profile** | (not managed here) | live, 4.9★ / 48 reviews, cid `16775034877156165672` | AM browser |

---

## 4. Dec 18–30, 2026 campaign: "remote-first launch + useful posts"

**Folder:** `C:\xampp\htdocs\apexsocialmedia\campaigns\2026-12-remote-first\`

| File | What it is |
|---|---|
| `posts.py` | Single source of truth: 16 posts (id, brand, date, time PKT, layout, on-image copy, link, LinkedIn caption, Instagram caption, X text, hashtags) |
| `render.py` | Renders every post to `out/<id>.png` (1080×1350, 4:5) with headless Chrome at 2× + Pillow LANCZOS. `python -X utf8 render.py [ids]` |
| `covers.py` | LinkedIn page covers `out/cover_linkedin_{ait,am}.png` (1128×191 layout at 2×; content kept right of the logo overlap) |
| `build_calendar.py` → `CALENDAR.md` | Schedule table + copy-paste captions per channel. Rebuild after editing `posts.py` |
| `out/` | Final PNGs (16 posts + 2 covers) |

**Design rules:** each post has its own layout (16 layouts) and its own decorative background, so nothing repeats. Apex IT = navy `#060E1C`/`#0C2140`, electric blue `#3D8BFF`, teal `#22D3B6`, Bahnschrift headings, white arrow logo. Apex Marketings = near-black `#0B0A08`, gold `#F2B705`/`#FFD866`, Georgia headings, gold M logo. Logos come from `C:\xampp\htdocs\apexsocialmedia\logos\`. Every post ends with a brand bar (logo, name, site).

**Content rules:** every claim must already be on that brand's website (Lighthouse 95+ bar, build-time ranges from the blog, Pak Gusu case, AM published starting rates, no ad-spend markup, accounts in the client's name). No invented stats, reviews or client names. All 16 links were checked (HTTP 200) on 2026-12-17.

| Date (PKT) | Apex IT 10:00 | Apex Marketings 13:00 |
|---|---|---|
| Fri Dec 18 | We're now remote-first | Remote-first. Results-first. (page launch) |
| Mon Dec 21 | 7 fixes for Lighthouse 95+ | Is your brand the answer? (AEO) |
| Tue Dec 22 | How long does it really take to build? | Clicks aren't customers (funnel) |
| Wed Dec 23 | Pak Gusu: B2B export site for the Gulf | Google Ads or Meta Ads first? |
| Thu Dec 24 | 5 questions to ask any software company | Rank in six GCC markets, not one |
| Mon Dec 28 | CI/CD: ship daily without breaking prod | Your accounts. Your data. Your name. |
| Tue Dec 29 | The one-page project brief | 5 leaks on your landing page |
| Wed Dec 30 | When custom beats SaaS (TCO chart) | First 90 days of SEO |

**Status per channel:**
- **LinkedIn: all 16 SCHEDULED and verified** in each page's "View all scheduled posts" list (image + alt text + caption + link + hashtags). To edit or cancel: Page admin → Page posts → Start a post → clock icon → "View all scheduled posts" → ⋯.
- **Facebook / Instagram:** not scheduled. Blocked on owner login (section 3). Captions are ready in `CALENDAR.md` (Instagram copy uses "link in bio"/DM CTAs).
- **X:** short copy ready in `CALENDAR.md`; no accounts exist yet.

### LinkedIn scheduling recipe (for the next agent)
- Composer: `https://www.linkedin.com/company/<id>/admin/page-posts/published/?share=true`. The scheduler shows **Pakistan Standard Time** (account location), so enter PKT directly. The PC clock is PST; ignore it.
- Order that works: upload image → alt text → Next → open "Schedule post" (clock) → pick the date by **clicking the calendar day button** (typing into the date box does not stick) → time field: focus, Ctrl+A, type `10:00 AM`, Tab → Next → **type the caption last** → click "Schedule".
- If you open the schedule dialog with a JavaScript `.click()` after typing the caption, the caption is wiped. Type the caption after the schedule step, and check the editor's text length before clicking Schedule.
- The file input appears as "Upload from computer" after clicking the photo icon. For the cover image, the "Add cover image" dialog exposes an "Upload single photo" input.

---

## 5. January 2027 GCC & Remote-First Campaign (`2027-01-gcc-growth`) — BUILT & RENDERED `2026-12-19`

- **Folder:** `C:\xampp\htdocs\apexsocialmedia\campaigns\2027-01-gcc-growth\`
- **Files generated:** `posts.py`, `render.py`, `build_calendar.py`, `CALENDAR.md`, and **16 verified `1080×1350` PNGs** (`out/ait09.png`–`ait16.png` + `out/am09.png`–`am16.png`, using the NEW official Apex IT blue arrow logo and official gold Apex Marketings M logo).
- **Schedule (Jan 4–14, 2027, Mon–Thu, 10:00 PKT AIT / 13:00 PKT AM):**
  - **Apex IT (8):** ALTR Group case study, DevOps glossary, Homesware UK case study, Infrastructure as Code (IaC) glossary, SZK Dubai case study, Docker vs Kubernetes glossary, ATSLCO Saudi Arabia case study, Cloverly HR product spotlight.
  - **Apex Marketings (8):** Dubai market hub, Published starting rates (`/pricing/`), Riyadh & KSA market hub, Free Marketing Budget Calculator, Doha & Qatar market hub, Free Marketing ROI Calculator, Cost Per Lead (CPL) glossary, MQL vs SQL glossary.
- **Verification:** All 16 live links verified `200 OK`; zero invented stats; remote wording updated (`"fully remote team, based in Rawalpindi"`); rendered PNGs visually verified. Ready to schedule on LinkedIn (USMAN profile) + Meta Business Suite + X!


---

## 9. Update 2026-12-17 (late session)

**Banners (all rendered, 2x, brand themes, content inside each platform's safe area)**: `apexsocialmedia/campaigns/2026-12-remote-first/banners.py` → `out/banner_fb_{ait,am}.png` (1640×624), `out/banner_x_{ait,am}.png` (1500×500), `out/banner_yt_{ait,am}.png` (2560×1440). Earlier: `cover_linkedin_{ait,am}.png` (2256×382), `featured_{ait,am}.png` (1600×900), `featured_1140x396_{ait,am}.png` (Agency Spotter). Logos copied to `out/logos/` so the browser extension can upload them.

**Cover / banner audit**

| Profile | Cover now | Action |
|---|---|---|
| LinkedIn AIT | has a cover | keep (or swap to `cover_linkedin_ait.png`) |
| LinkedIn AM | `cover_linkedin_am.png` uploaded | done |
| Facebook AIT (61563293745322) | **no cover**; About still shows old Islamabad street address | owner: upload `banner_fb_ait.png`, change address to Rawalpindi city-level. The agent's browsers only hold Sohaib Aftab's personal FB, which has no Page role |
| Facebook AM | has a cover | optional swap to `banner_fb_am.png` |
| YouTube @apexitsolutionsofficial | old black "Be the apex of your industry" banner | owner: upload `banner_yt_ait.png` in YouTube Studio (studio.youtube.com is blocked for the extension) |
| X | **DONE 2026-12-17 late** — both brand browsers are logged into the brand X accounts | AIT: header + new-logo avatar + bio/location/site. AM: header + bio + location (was GPS coords) + site |
| GBP AM | has cover, logo, team photos | done |
| Agency Spotter AIT + AM | featured images uploaded | done |

**Logins:** the USMAN browser's LinkedIn session had expired. Re-signed in via Google one-tap as usman.ahsan2115@gmail.com; that account is admin of both LinkedIn pages.

**Reviews:** client review-request WhatsApp kit is in `REVIEW_REQUESTS.md` (links, client→platform map, EN + Roman Urdu messages, follow-up). Policy: clients write their own reviews. The agent does not write or post reviews from client accounts (e.g. the Pak Gusu browser); that is review fraud under Google/Clutch/Trustpilot rules and the FTC fake-review rule, and it risks the profiles' existing ratings.

**Leads seen in info@apexmarketings.com (not yet answered as far as the agent can tell):** contact-form enquiries from Joanna Riggs (Dec 17), Asad Applicant (Dec 15), Syed Hassan Jamal (Dec 13); email from Saad Kabeer (Dec 16) about 24-hour replies across markets.


## 10. Apex IT logo update (2026-12-17, owner-supplied)

The owner supplied the official Apex IT logo (`Downloads/Apex It (1).png`, 1080×1080 transparent: blue arrow mark + black "APEX / IT SOLUTIONS" wordmark). Master copy: `apexsocialmedia/logos/apex_it_logo_new.png`. Derived files, also in `apexit/docs/growth-plan/brand-assets/`:

| File | Use |
|---|---|
| `apex_it_lockup_light.png` | lockup, black text: light backgrounds, documents, directories with white pages |
| `apex_it_lockup_dark.png` | lockup, text recoloured white: dark banners and social images |
| `apex_it_mark.png` | arrow mark only, transparent |
| `apex_it_mark_square_400.png` | mark on white 400×400: profile pictures / page logos |
| `apex_it_logo_square_512_new.png` / `_dark.png` | lockup on white / on navy 512×512: directory logo fields |

Applied so far: LinkedIn AIT page logo + new cover (`cover_linkedin_ait.png`); Agency Spotter AIT logo + featured image. All AIT renders (`covers.py`, `featured.py`, `banners.py`, `render.py` via `THEME["ait"]["lockup"]`/`["logo"]`) now use it. The 8 LinkedIn posts scheduled for Dec 18–30 were rendered before the change and still show the old white arrow (same shape, so they're acceptable). Re-render them via `render.py` for any future posts.
Still using the old logo (owner login needed): Facebook AIT profile picture, YouTube avatar, Instagram @apexit.co, Clutch/The Manifest, TechBehemoths, Sortlist, Trustpilot, TopDevelopers, (website is DONE, see below).

**Website (apexitsolutions.co), deployed 2026-12-17:** `img/icons/logo svg.svg` + `logo svg2.svg` replaced with the new left-pointing mark in brand blues `#0A79BE` / `#0C5484` (same filenames, so all ~100 pages and the frame includes pick it up with no PHP edits). The old mark pointed right and was black (desktop) / white (mobile). `favicon.png` is now a 96×96 transparent mark; new `apple-touch-icon.png` (180, white bg); new `img/apex-it-solutions-logo.png` (600×600 lockup on white). `include/head_shared.php`: apple-touch link → `apple-touch-icon.png`; Organization JSON-LD `logo.url`/`contentUrl` → the PNG (+ width/height 600), because Google ignores SVG logos. Verified: php -l OK, md5 local = live, all URLs 200, JSON-LD 0 errors on /, /about/, /services/, IndexNow 200. Backup: `~/apex-deploy-20261217/ait-logo-before.tar.gz`. Apex Marketings site logo is unchanged.

## 11. Directory pass, 2026-12-17 (final late session)

- **SelectedFirms AIT**: all 4 listing steps submitted ("Thanks for submitting your details. We will be reviewing and activate your agency"). Dashboard `selectedfirms.co/agency/listing`, AIT browser, account usmanahsan2115@gmail.com. Location "Remote-first team, Rawalpindi (no walk-in office)", company phone +92 309 5273505, new-logo 512 square. Services/industry split is in doc 06.
- **Agency Spotter AIT**: phone corrected to the company number +92 309 5273505, LinkedIn added, Industry = IT & Services, Audience = B2B. Facebook `profile.php?id=` URLs fail their validator; leave blank.
- **Agency Spotter AM**: public email changed to info@apexmarketings.com (was the Gmail), LinkedIn added, Industry = Marketing & Advertising, Audience = B2B.
- **Clutch AM**: still loops. Service lines had been lost and were re-entered (SEO 35 / Social 25 / PPC 20 / Web Design 20). "Complete Profile" fires no save request, and `/onboarding/services` bounces to `/onboarding/company`. The owner needs to walk steps 2→5 by hand or contact Clutch support. Numeric provider id is 2795215.
- **GoodFirms + DesignRush (both brands)**: signup forms are prefilled in each brand's browser (name, company, title, site, info@ email, phone). The owner only types the password, passes Cloudflare, and clicks the verification email. The agent then fills the profile from the profile kit.
- Phone rule for directories: **AIT company line +92 309 5273505**. **AM line and Usman's direct line +92 339 2012739**.

## 12. Directory pass 2, 2026-12-17 (late night)

- **DesignRush AIT**: submitted, under review. Logo `apex_it_lockup_light.png`, photos `banner_yt_ait.png`, `ait01.png`, `ait03.png` (DesignRush rejects images under 800×480, so `featured_1140x396` can't be used). 10 key clients, 7 top services, 10 industries.
- **DesignRush AM**: submitted, under review. Logo `apexmarketings-logo-512-light.png`, photos `banner_yt_am.png`, `am01.png`, `am03.png`. No price figures in the copy while the AM pricing question is open.
- **GoodFirms AM**: all 4 steps saved, "Your company has been successfully registered". Field rules learned: tagline rejects `&` and acronym-heavy text; the collapsed "AI TOOLS & PURPOSE" section is required; services must total 100% and each service's focus areas must also total 100%; industries must total 100%. Description is CKEditor5 (`.ck-editor__editable.ckeditorInstance.setData`). 500×500 logos: `out/logos/apexmarketings-logo-500-light.png`, `apex_it_logo_square_500_new.png`.
- **GoodFirms AIT**: owner signed up; all 4 steps submitted ("successfully registered", 64%). Services Software 35 / Web 25 / Mobile 15 / Cloud 15 / AI 10 with focus areas (doc 06 row).
- **Website**: 12 AIT meta descriptions shortened and deployed (see doc 06).
- **Report**: `docs/growth-plan/Apex_Growth_Report_Dec2026.pdf` rebuilt for Dec 4–17 (source `docs/growth-plan/report/report.html`; render with headless Edge/Chrome `--print-to-pdf`).
- **Listing wording fixed (late night):** DesignRush AIT + AM address line → "Fully remote team" (city Rawalpindi, 46000); SelectedFirms AIT step 2 address → "Fully remote team, Rawalpindi" (verified saved). DesignRush AIT logo was cropped to "IT SOLUTIO" in its 2:1 box; replaced with `out/logos/apex_it_lockup_1200x600_white.png` (padded 2:1). Clutch AM now fixed too (see below).
- **Manual tabs left open for the owner (2026-12-17 late):** AIT browser: TopDevelopers login, TechBehemoths login, Clutch login, Facebook AIT page (needs the admin profile). AM browser: Clutch onboarding, SelectedFirms login, TopDevelopers login, Facebook AM page (current FB profile has no Page role). Blocked for the extension, open by hand: Trustpilot business app, YouTube Studio, Instagram, TechBehemoths (AM browser), Sortlist app.
- **Clutch AM loop solved (2026-12-17 late):** **FIXED 2026-12-17 late: Clutch AM onboarding completed, "Your profile was successfully created", now "under review" on the free plan (vendor dashboard reachable).** Root cause of the loop: the HQ address was free text, so the structured Zip/Address fields under it were empty and the server kept bouncing back to step 2. Fix = pick "Rawalpindi, Pakistan" from the address autocomplete, then fill Zip 46000 and Address "Fully remote team". Tagline changed to "SEO, AI visibility and paid ads for growing brands" (50-char max, no `&`). Service lines re-entered SEO 35 / PPC 25 / Social 20 / CRO 10 / Digital Strategy 10 (type into the % boxes, then Enter). Declined the $499/yr verification upsell.
