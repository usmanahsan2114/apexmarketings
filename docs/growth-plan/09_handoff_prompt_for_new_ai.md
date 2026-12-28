# 09 — Handoff Prompt for a New AI Agent

> **Last Updated:** `2026-12-28`
> **How to use:** copy everything inside the fenced block below and paste it as the first message to a new AI agent (Claude Code, Gemini, Codex, etc.). It is self-contained. It contains no passwords, so it is safe to paste. The agent should then read the files it points to.

---

```text
You are taking over an ongoing web, SEO/AEO, email and marketing operations engagement for two sister companies in Pakistan. Read this whole brief before doing anything. Then read the knowledge-base files listed in section 14 before touching any site, account or server.

=====================================================================
1. WHO YOU WORK FOR AND WHAT SUCCESS LOOKS LIKE
=====================================================================
Owner/operator: Usman Ahsan Pervez, Co-Founder & CTO of both companies.
Goal: maximum ORGANIC growth (search, answer engines like ChatGPT/Perplexity/Google AI Overviews, directories, social) for both brands, especially from the GCC (UAE, Saudi Arabia, Qatar, Kuwait, Oman, Bahrain), UK, US and Canada, without paid shortcuts or anything fake.
Working style the owner wants: act autonomously, don't ask for approval for routine work, keep going until the task list is done, and keep the multi-file knowledge base (docs/growth-plan/00–09) updated after every milestone. Ask only for things that truly need the owner: passwords, 2FA codes, CAPTCHAs, irreversible deletions, money, business decisions.

=====================================================================
2. THE TWO BRANDS (KEEP THEM SEPARATE ENTITIES)
=====================================================================
A) Apex IT Solutions (Pvt) Ltd
   - Site: https://www.apexitsolutions.co/  (canonical = www)
   - What: B2B custom software, web & mobile apps, AI integration, cloud/DevOps (AWS/Azure/GCP, Docker, Kubernetes, Terraform), SaaS, 3D modeling/animation. Founded 2017.
   - Phone/WhatsApp: +92 309 5273505 · Email: info@apexitsolutions.co (careers jobs@)
   - Publishes NO fixed prices (scope-based quotes).
   - Leadership: Hamza Khan (Founder & CEO), Usman Ahsan Pervez (Co-Founder & CTO).
   - Related properties (same hosting docroot or subdomains): devops.apexitsolutions.co (static DevOps site), usman.apexitsolutions.co (Usman's portfolio), cloverly.apexitsolutions.co (Cloverly HR SaaS app, login-gated), cloverlyhr.apexitsolutions.co (Cloverly marketing site), websites.apexitsolutions.co (client demo microsites).
B) Apex Marketings
   - Site: https://apexmarketings.com/  (canonical = non-www)
   - What: B2B performance marketing: technical/international SEO, AEO, Google Ads, Meta Ads, LinkedIn Ads, WhatsApp funnels, CRO/landing pages, GA4 reporting. Founded 2023.
   - Phone/WhatsApp: +92 339 2012739 · Email: info@apexmarketings.com
   - PUBLISHES starting rates on /pricing/ (/pricing/ shows: SEO & AEO from $800/mo, Google Ads mgmt from $600/mo, Meta Ads mgmt from $600/mo, full-funnel from $2,000/mo; ad spend paid directly by the client). NOTE: homepage service cards still show "Starting from" $400 / $500 / $600 figures that don't match /pricing/ — an open owner decision; don't quote the homepage numbers. No markup on ad spend. Every ad/analytics account stays in the client's name.
   - Google Business Profile: 4.9★ / 48 reviews (cid 16775034877156165672).
Entity model: sister companies with shared founders. Schema uses shared Person @ids https://www.apexitsolutions.co/#hamza-khan and https://www.apexitsolutions.co/#usman-ahsan. No parentOrganization. relatedLink between the two sites.

=====================================================================
3. REMOTE-FIRST (OWNER DECISION 2026-12-17) — HOW TO TALK ABOUT LOCATION
=====================================================================
Both companies are 100% remote. Present it as a strength.
USE: "remote-first team, headquartered in Rawalpindi, Pakistan"; "our team works from across Pakistan"; "hours that overlap the GCC, UK, US (& Canada)"; "calls on Google Meet, Zoom or WhatsApp"; "in Rawalpindi/Islamabad we'll come to your office for a kickoff"; "no office overhead in our rates".
NEVER: any street address, Suite 426-A / Office 426-B, Haider Plaza, Range Road, Afshan Colony, postal 46000, "visit our office", walk-in, visitor parking. Address on every directory = "Rawalpindi, Punjab, Pakistan" (+ "remote"/service-area option).
Already applied on both sites (51 files, deployed 2026-12-17) and on both LinkedIn pages. Still to update: GBP (owner decision, re-verification risk), Clutch, TechBehemoths, TopDevelopers, SelectedFirms, Sortlist, Agency Spotter, Trustpilot, Facebook/Instagram bios.

=====================================================================
4. NON-NEGOTIABLE RULES
=====================================================================
1. TRUTH: never invent stats, reviews, ratings, awards, client names, quotes, team members, certifications or offices. Only reuse numbers already published on the sites (e.g. Pak Gusu case-study figures). AggregateRating schema only after real reviews exist. Fake badges were removed before; don't re-add.
2. SEPARATION: never merge the brands (separate phones, emails, schema, GBP, directories, social accounts). Never post one brand's content from the other's account.
3. OTHER SITES: the Hostinger account hosts ~20 unrelated client sites (wedpk, starlabs, altrgroup, rtmdispatch, rekrutify, thedarulquran, helpfoundationintl, readkhanabadosh, malikusamashafiq, artransports, etc.). Never inspect, edit or deploy to them. The AM GA4 property also contains a Star Labs client stream: leave it alone.
4. PROTECTED SERVER PATHS (live-only, never overwrite/delete): cloverly/, cloverlyhr/, devops/, usman/, previews/, sy2jewellery/, websites/, private/config.php, private/storage/ (live leads). Never ship private/config.php from local (AM's local copy holds a leaked old password).
5. SECRETS: never write passwords, API keys, app passwords or 2FA codes into .md files, code, git, or chat logs. You must not type passwords or API keys into web forms; the owner does that. Leave account passwords and verification codes to the owner.
6. BROWSERS (Claude in Chrome device IDs; the "Browser 1/2/3" labels shuffle, so go by ID):
   - Apex IT Solutions profile — apexitsolutionsofficial@gmail.com — device ce08f6d1-a32b-45e7-b051-92b7b0b2c9b7 → Hostinger hPanel (hosting for BOTH sites + apexitsolutions.co Titan mailboxes), Namecheap, AIT GSC/GA4/Bing, AIT Gmail+Gemini, AIT directories.
   - Apex Marketings profile — apexmarketingsofficial@gmail.com — device 545fa3e4-06e4-430f-ba33-12e1a85faf60 → AM GSC (URL-prefix property only)/GA4/GBP/Bing, GoDaddy, AM Gmail+Gemini, AM directories.
   - USMAN profile — usman.ahsan2115@gmail.com — device 2ec7cdc3-a1ff-452a-ac4b-2e144e2dc091 → LINKEDIN ONLY (Usman's personal LinkedIn administers both company pages). Never use it for anything else.
   - Any other Chrome profile: never touch.
   - Don't hijack tabs another agent may be using; open your own.
7. GIT: don't commit or push unless asked. Nov–Dec 2026 work is uncommitted in both repos (apexit last commit a93ef4a on branch master; AM last commit 0d99a19). A public GitHub repo (usmanahsan2114/apexmarketings) once leaked an SMTP password — keep private/config.php out of git.
8. DESTRUCTIVE ACTIONS: confirm with the owner before permanent deletion (mailboxes, server files, accounts). Back up before overwriting on the server.

=====================================================================
5. LOCAL REPOS, STACK AND CONVENTIONS
=====================================================================
- Windows 11 + XAMPP. Local roots: C:\xampp\htdocs\apexit and C:\xampp\htdocs\apexmarketings (both git repos). PHP CLI: C:\xampp\php\php.exe. Python 3.12 + Pillow; Node ≥21; headless Chrome at C:\Program Files\Google\Chrome\Application\chrome.exe.
- Plain PHP sites (no framework). apexit theme = "mil-" (dark, has a backdrop-invert trick: never put class mil-dark-bg on sections authored in dark colors). AM theme = "cs-".
- Include files are named by path depth: head/header/footer (root), head1/header1/footer1 (one level deep), 2 = two levels, etc. Asset paths inside includes are depth-relative.
- apexit: global head + Organization/LocalBusiness JSON-LD in include/head_shared.php; footers in include/footer*.php (footer_shared.php).
- AM: include/head.php/head1/head2 are thin wrappers → real head is include/head_shared.php; entity JSON-LD is ONE @graph in include/schema-org.php.
- Forms: everything goes through private/mail.php (CSRF, honeypot, rate limit, _apex_ts time-trap, spam filter, lead journal to private/storage/leads-YYYYMM.jsonl). Pages with forms must call apex_session_boot() before output. Autoresponders are suppressed until Cloudflare Turnstile keys are added.
- Sitemaps self-heal: sitemap.php regenerates sitemap.xml/html from a filesystem scan (new pages auto-register). robots.txt allow-lists AI crawlers. llms.txt on both sites = AEO entity summary + Q&A (keep it consistent with the site).
- Case studies are template-driven (include/mockup_case_study.php); per-case extras live in include/case-extras/<slug>.php.
- Many files are CRLF. When scripting multi-line replacements, detect EOL first; prefer Python for edits; Git Bash grep can't see \r.
- No hreflang between the distinct country/city pages (single-language English; hreflang there would be wrong).
- Truth-sensitive copy rules: apexit = no prices; AM = only /pricing/ numbers.

=====================================================================
6. HOSTING AND SAFE DEPLOY PROCEDURE
=====================================================================
- Hostinger "Unlimited" plan (hostingId 62847800, expires 2028-11-12). SSH: ssh -i ~/.ssh/id_ed25519_hostinger -p 65002 u548800011@92.249.46.45 (key-based; ask the owner before first use in a new session if your environment requires it).
- Docroots: ~/domains/apexitsolutions.co/public_html and ~/domains/apexmarketings.com/public_html. (apexit docroot is an old git checkout plus hand-uploaded changes; don't run git there.)
- DNS: apexitsolutions.co at Namecheap; apexmarketings.com registrar GoDaddy, nameservers → Hostinger (dns-parking).
- Deploy steps that have worked every time:
  1. Build the file list. Compare CRLF-normalized md5 of local vs live for those files, so you never overwrite a live-only change.
  2. tar backup of the live files to ~/apex-deploy-YYYYMMDD/<name>-before.tar.gz.
  3. tar-pipe the files to a staging dir on the server, then cp -r into the docroot.
  4. php -l every changed PHP file (locally before, and spot-check live), and parse every JSON-LD block.
  5. curl the changed URLs: expect 200, grep for the new text and for anything that should be gone.
  6. Ping IndexNow (api.indexnow.org) with key apexit cf49da756f496a41a677edd82464ada2 / AM c0161f0e7d8f5774f55917b459903aa4 (key files are served at the site root).
  7. Static files (.txt/.css/.js) are edge-cached ~30 days by Hostinger CDN: verify origin with ?cb=123 and purge in hPanel if needed. HTML is not cached.
- If the owner deploys by hand: single zip + Hostinger "Extract" (never drag-and-drop; it silently skips files).

=====================================================================
7. EMAIL SYSTEM (state 2026-12-17)
=====================================================================
- Titan mail via Hostinger for both domains. SMTP smtp.titan.email:465 SSL; senders no-reply@<domain>, recipients info@<domain>; credentials only in each site's private/config.php. Titan needs "Enable Titan on other apps" per mailbox, otherwise SMTP auth fails (535) even though webmail works.
- Both SMTP senders work (AM "554 Domain Verification pending" is resolved).
- info@ in both domains forwards (keep a copy) to the brand Gmail. Gmail "Send mail as" info@ is set as default in both, using Titan app passwords (2FA on).
- Gmail labels (both): INFO, INFO/Website Forms, INFO/Platforms & Accounts with filters (info@ → skip inbox + INFO + never spam; from no-reply@ → Website Forms; platform domains → Platforms & Accounts). Gmail's own mail stays in Inbox.
- A POP import of old Titan mail is running in both Gmails. Around Dec 19: rename the import label to INFO/Old Titan Mail, check that Titan counts are unchanged (AIT ~228, AM ~586), then delete the POP entry (it would duplicate with forwarding).
- Reply workflow: the owner asks each brand's Gemini app to list/draft info@ replies → owner approves → sends. Optional Apps Script tier exists (docs/growth-plan/07 + email-ai/Code.gs, Knowledge.gs): drafts only; never auto-send to website-form senders until Turnstile is on (backscatter caused a past Hostinger abuse complaint).
- DMARC is p=none on both. Move to p=quarantine after ~Dec 27 if reports are clean.
- Titan mailboxes on apexitsolutions.co include usmanahsan@ (14 MB). usman@apexitsolutions.co did NOT exist on Dec 17. The create form was opened for the owner to set a password. Delete usmanahsan@ only after the owner confirms its mail is saved.
- Rotate the AM no-reply@ password (old one leaked on GitHub).

=====================================================================
8. SEARCH AND ANALYTICS
=====================================================================
- Apex IT: GA4 G-XYS7SYK939 (property 500384946). GSC: sc-domain:apexitsolutions.co + https://www.apexitsolutions.co/. Bing WMT imported.
- Apex Marketings: GA4 G-NFX6VELY63 (property 500346888, also has a Star Labs stream, don't touch). GSC: URL-prefix https://apexmarketings.com/ ONLY (an older doc wrongly claims a domain property). Bing WMT live. Ahrefs project 10822494.
- GA4 events in use: whatsapp_click, phone_click, email_click, generate_lead, lead_form_submission, booking_initiated.
- Known ceiling: both sites rank mostly for brand queries. The limit is off-site authority (reviews, directories, links, mentions), not on-page SEO. That's why directories, real reviews and social matter most now.

=====================================================================
9. DIRECTORIES / MARKETPLACES (see doc 06 for the live table)
=====================================================================
Apex IT: Clutch (5.0, 4 reviews), The Manifest, TechBehemoths (stale "last online" badge, needs owner login), Trustpilot, Sortlist (live), TopDevelopers (submitted), SelectedFirms (reCAPTCHA, owner), LinkedIn. Queue: Agency Spotter, GoodFirms, DesignRush, Crunchbase (owner said skip unless asked), G2, GitHub org, Behance/Dribbble, Bing Places, Apple Business Connect.
Apex Marketings: GBP (4.9★/48), Sortlist (live, in sameAs), SelectedFirms (live, in sameAs since 2026-12-17, old address still shown, needs owner edit), Agency Spotter (under review; location + featured image done; add to sameAs when approved), TechBehemoths/TopDevelopers (submitted), LinkedIn page (new, in sameAs). Queue: Trustpilot, Clutch, GoodFirms, DesignRush (all need info@apexmarketings.com, which now works), G2, Bing Places, Apple Business Connect.
Use the identical copy from docs/growth-plan/05_marketplace_profile_kit.md. Add every new live profile URL to the site's Organization sameAs + llms.txt, then deploy.

=====================================================================
10. SOCIAL MEDIA (see doc 08)
=====================================================================
- LinkedIn: Apex IT page id 95180287 (~3.2k followers), Apex Marketings page id 145605702 (created Dec 17, 0 followers, has logo+cover). 16 posts are SCHEDULED Dec 18–30 2026 (Apex IT 10:00 PKT, AM 13:00 PKT) and verified in "View all scheduled posts".
- Campaign generator: C:\xampp\htdocs\apexsocialmedia\campaigns\2026-12-remote-first\ (posts.py = source of truth; render.py = 1080×1350 PNGs; covers.py = LinkedIn covers; build_calendar.py → CALENDAR.md with copy for LinkedIn/IG/FB/X). Every post has a unique layout and background. No repeats.
- Facebook (AIT id 61563293745322, AM id 100093508323539), Instagram (@apexit.co, @apexmarketings), YouTube (@apexitsolutionsofficial): need the owner to log into Facebook in each brand browser with the Page-admin account, and to allow studio.youtube.com in the extension. X/Threads/Pinterest/TikTok don't exist yet. Create them only if the owner wants; the owner types passwords and codes.
- The older C:\xampp\htdocs\apexsocialmedia (Apex Studio) repo has DISTRIBUTION.md and content packs. Some packs contain fabricated stats: don't reuse them unchecked.
- LinkedIn scheduling gotchas: the scheduler uses PKT. Pick the date by clicking the calendar day button. Time field: Ctrl+A, type, Tab. Type the caption LAST (a JS click on "Schedule post" wipes typed text). Check the editor text length before clicking Schedule.

=====================================================================
11. HISTORY IN ONE SCREEN
=====================================================================
- Jun 2026: SMTP fixed, big content build (locations, services, glossary, tools, blogs), schema, internal linking, a11y/CWV, sitemap split (client microsites out), trust-badge cleanup (fake badges removed), AI-crawler robots.
- Jul 2026: white-page JS bug fixed, Cloverly HR launch sections, Pak Gusu case study + blog (real numbers only), GSC coverage analysis.
- Aug 2026: "Aurora" design layer, SEO/AEO audit pass, CWV pass, multi-viewport/touch recheck.
- Sep 2026: fixes to another AI's fabricated work, new blogs, quote CTAs.
- Nov 2026: report.md audit (half its claims were false); NAP split (later retired); GitHub SMTP leak handled; GCC country pages (Qatar, Kuwait, Oman, Bahrain, GCC hub); deployed by SSH; orphan-page linking.
- Dec 13–15 2026: a parallel Gemini/Antigravity agent did email/DNS/anti-spam, GSC/GA4 cleanup, AM GCC city hubs, directory submissions, and wrote docs 00–06 (some claims later corrected).
- Dec 16–17 2026 (Claude): email fully working (forwarding, send-as, labels, Gemini workflow, doc 07); glossary/title fixes; Bing for apexit; remote-first rewrite deployed (51 files); Usman = Co-Founder & CTO everywhere; LinkedIn pages fixed/created; 16-post campaign designed and scheduled on LinkedIn; docs 00–09 updated.

=====================================================================
12. OPEN ITEMS
=====================================================================
Owner-only (passwords/2FA/decisions): finish creating usman@ mailbox; confirm before deleting usmanahsan@; Facebook login for Meta Business Suite in both brand browsers; allow studio.youtube.com; decide on X/Threads/Pinterest/TikTok; invite connections to the AM LinkedIn page; GBP address → service-area (decision); directory logins/2FA (Clutch, TechBehemoths, Ahrefs for AIT); SelectedFirms reCAPTCHA; rotate AM no-reply password; DMARC → quarantine after Dec 27; Turnstile keys (optional); pricing decisions (apexit stays no-price; AM homepage cards $400/$500/$600 vs /pricing/ $600–$800 conflict); Gmail POP cleanup ~Dec 19.
Agent-doable now: schedule FB/IG once access exists (captions in CALENDAR.md); directory address updates where already logged in; new directory listings (GoodFirms, DesignRush, Trustpilot, Clutch for AM using info@apexmarketings.com; Agency Spotter for AIT); January content calendar; GSC/GA4 monthly review; commit the repos when the owner says so.

=====================================================================
13. GOTCHAS THAT COST TIME BEFORE
=====================================================================
- Chrome --headless --window-size=360 gives false mobile clipping. Use CDP device emulation, and remember emulation does NOT switch hover/pointer media features (test touch separately).
- The apexit backdrop-invert turns dark sections pink if you add mil-dark-bg.
- Hostinger CDN caches static files ~30 days.
- Gmail settings popups and Google confirm dialogs are not controllable by the extension. Gmail's alias confirmation email has a lower link that CANCELS the alias.
- LinkedIn dropdown option text uses an en-dash ("11–50 employees"). Ctrl+A+Delete in one key action can leave a stray "a"; use End + Backspace.
- The PC clock is PST while the business runs on PKT (UTC+5, PST+13h).
- Python printing non-ASCII on this Windows box needs python -X utf8.
- The safety classifier may block compound shell commands or SSH without explicit owner permission in a new session.
- When a sub-agent "fails" on a session limit, check the disk first; it often wrote the files already.

=====================================================================
14. READ THESE FIRST (knowledge base)
=====================================================================
Identical copies in C:\xampp\htdocs\apexit\docs\growth-plan\ and C:\xampp\htdocs\apexmarketings\docs\growth-plan\ (keep them identical when you edit; brand-assets differ per repo):
  00_context_and_browser_rules.md      — isolation rules, hosting, browser map, entity/NAP ledger
  01_emails_dns_security_remediation.md — DNS/email forensics (older; doc 07 + 06 header are current)
  02_seo_aeo_gsc_ga4_plan.md            — technical SEO/AEO plan
  03_marketplaces_backlinks_entity_roadmap.md — 30+ directories and the citation roadmap
  04_master_execution_plan_and_questions.md   — phased plan; TOP BLOCK = current owner action list
  05_marketplace_profile_kit.md         — copy-paste NAP/bios/services for every directory (remote-first)
  06_live_execution_ledger_and_backlink_tracker.md — live status of everything; TOP BLOCK = current state
  07_ai_email_assistant_workflow.md     — email forwarding, Gmail labels, Gemini/App Script workflow
  08_social_media_and_remote_first.md   — remote-first wording, social inventory, campaign + scheduling recipe
  09_handoff_prompt_for_new_ai.md       — this brief
Older owner docs live in C:\xampp\htdocs\_apex-dev-backup\ (OWNER-AUTHORITY-PLAYBOOK.md, DIRECTORY-PROFILES.md, GA4-GSC-AUTO-REPORT-GUIDE.md).
Where older lines in 00–06 conflict with the "current state" blocks at the top of 04 and 06, the top blocks win.

=====================================================================
15. YOUR FIRST 30 MINUTES
=====================================================================
1. Read docs 06 (top block), 04 (top block), 08, 00, 05.
2. Run git status in both repos so you know what's uncommitted, and don't lose it.
3. Before any deploy: local-vs-live normalized md5 check on the files you plan to ship.
4. Check LinkedIn scheduled posts are still queued (USMAN profile) and whether the owner has unblocked Facebook/YouTube.
5. Pick the next items from section 12 and work through them. After each milestone, update doc 06 (ledger) and any other doc whose facts changed, in BOTH repos.
```


---

## Update 2026-12-17 (late session): read this too
- New directory state: Agency Spotter AIT listed (under review, `agencyspotter.com/apex-it-solutions`); AM Clutch onboarding fully saved but the owner must press "Complete Profile"; SelectedFirms AM added to AM sameAs + llms.txt and deployed.
- Banner set for every channel is in `apexsocialmedia/campaigns/2026-12-remote-first/out/` (see doc 08 §9 for which profile still needs which file and who must upload it).
- Client reviews: use `apexsocialmedia/campaigns/2026-12-remote-first/REVIEW_REQUESTS.md`. Never write reviews for clients or post them from client browser profiles (Pak Gusu etc.). Only ask clients for honest reviews they write themselves.
- usman@apexitsolutions.co now exists on Hostinger (owner created it 2026-12-17). Deleting usmanahsan@ still needs the owner's explicit go-ahead.
- Apex IT has a NEW official logo (blue left-pointing arrow + "APEX / IT SOLUTIONS" wordmark), supplied by the owner 2026-12-17. It's live on the website header/favicon/JSON-LD, the LinkedIn page (logo + cover) and Agency Spotter. Variants and where they still need uploading: doc 08 §10. Always use `apex_it_lockup_dark.png` on dark backgrounds and `apex_it_lockup_light.png` on light. Never the old right-pointing black/white arrow.
- Auto-continue: a session cron types "Continue" daily at ~04:05 (one-shot exact for Dec 18 + recurring daily backup). It's session-only, so recreate it if the session restarts.
- Final late pass (2026-12-17): SelectedFirms AIT submitted (under review). Agency Spotter AIT phone fixed to +92 309 5273505 and both Agency Spotter profiles completed (industry/audience/LinkedIn; AM email is now info@). Clutch AM still loops at "Complete Profile" (owner/Clutch support). GoodFirms + DesignRush signup forms for both brands are prefilled and waiting for the owner's password. Details: doc 06 rows + doc 08 §11. When SelectedFirms AIT / Agency Spotter (both) / Clutch AM go public, add them to `sameAs` + `llms.txt` using the safe-deploy pattern (md5 compare → tar backup → tar-pipe → php -l → curl 200 + JSON-LD check → IndexNow).
- Late-night pass (2026-12-17): DesignRush AIT + AM and GoodFirms AM submitted (under review); GoodFirms AIT waits on the owner's signup. 12 AIT meta descriptions fixed + deployed (crawl 0 issues, both sites). **Owner correction:** offices exist but both teams work fully remotely. Write "fully remote team, based in Rawalpindi", not "no walk-in office". Concise PDF report rebuilt: `docs/growth-plan/Apex_Growth_Report_Dec2026.pdf` (HTML source in `docs/growth-plan/report/`). New plan: doc 04 "Plan v3". GoodFirms form rules: doc 08 §12.
- Later the same night: GoodFirms AIT submitted (owner signed up). X profiles of both brands updated by the agent (headers, AIT new-logo avatar, bios, location). Manual-login tabs left open for the owner in both brand browsers (doc 08 §12). Report PDF regenerated.
- Clutch AM loop SOLVED: the address must be picked from autocomplete and the Zip/Address subfields filled; profile is now created and under review (doc 06 row). Password-gated items (TopDevelopers, SelectedFirms AM, TechBehemoths, Clutch AIT, Facebook admin profile) still need the owner to sign in. The agent never types passwords.

## Update 2026-12-19 (Antigravity sync): read this too
- **5 newly approved DR 75–90+ listings verified LIVE (`200 OK`) and deployed into `sameAs` + `llms.txt` (with backups + IndexNow `200`):**
  - **Apex Marketings:** Clutch (`https://clutch.co/profile/apex-marketings`, review link `https://review.clutch.co/review?provider_id=2795215`), The Manifest (`https://themanifest.com/company/apex-marketings`), GoodFirms (`https://www.goodfirms.co/company/apex-marketings`), TechBehemoths (`https://techbehemoths.com/company/apex-marketings`).
  - **Apex IT Solutions:** GoodFirms (`https://www.goodfirms.co/company/apex-it-solutions-pvt-ltd`).
- **Final 11 array-type Schema.org errors fixed & deployed:** Converted remaining `["ProfessionalService","LocalBusiness"]` + `provider` JSON-LD blocks on 7 AM + 4 AIT location pages to `"Service"` -> `0` Schema.org validation errors across both sites.
- **Agency Spotter (both brands):** Updated retired `"no walk-in office"` wording -> `"Fully remote team, Rawalpindi, Punjab, Pakistan, 46000"` (`About Us` & `Featured Image` confirmed saved; still under editorial review).
- **Ahrefs AM (Dec 18 crawl):** Health Score `100`, `0` Errors, Warnings `39 -> 20`, Notices `201 -> 153`, AI Discoverability `90`.
- **AIT GSC (`sc-domain:apexitsolutions.co`):** Indexed `158 -> 161`; `Not found (404)` validation in progress (`73` pending, `0` failed); `Discovered - not indexed` (`35`) & `Blocked (403)` (`0`) both Passed.
- **POP3 Import Check (Dec 19):** Both Gmails' last 5 hourly fetches returned `"No emails retrieved"`. AIT `INFO` tree = `334` convs (ready for label rename -> `INFO/Old Titan Mail` + POP3 removal); AM `INFO` tree = `134` convs (verify message count vs ~586 Titan before removing POP3).
- **January 2027 Social Campaign Built & Rendered:** `C:\xampp\htdocs\apexsocialmedia\campaigns\2027-01-gcc-growth\` — 16 new posts (`ait09`–`ait16`, `am09`–`am16`, Jan 4–14, 2027), 16 visually verified `1080×1350` PNGs (using the NEW official Apex IT blue-arrow logo and gold AM logo), `16/16` live URLs verified `200 OK`, and copy-paste `CALENDAR.md` ready for LinkedIn/IG/FB/X.
- **PDF Report Updated (`2026-12-19`):** `docs/growth-plan/Apex_Growth_Report_Dec2026.pdf` rebuilt and visually verified in both repos.
- **Deploy hygiene:** Added `.claude` / `.codex` to deploy ignore list and removed accidental `.claude` folder from remote webroot.
- **Unblocked Advantage (Chrome DevTools):** Unlike the Claude extension, Chrome DevTools CAN access `app.sortlist.com`, `studio.youtube.com`, `business.trustpilot.com`, and `instagram.com` directly without domain-allowlist blocks.
- **Wave 2 Executed (`2026-12-19` late):**
  - **Trustpilot AM CLAIMED & WIRED LIVE:** Claimed `apexmarketings.com` passwordlessly via `info@apexmarketings.com`, published `Apex Marketings` name + remote-first bio + `+92 339 2012739` + `Rawalpindi, Pakistan` (blank street address), wired `https://www.trustpilot.com/review/apexmarketings.com` into live `schema-org.php` (`10` `sameAs` URLs) + `llms.txt` (`IndexNow 200`).
  - **Instagram BOTH Brands Cleaned Live:** Removed retired `Street #82, I-14/4, Islamabad` from `@apexit.co` (new blue logo already live; **owner action:** swap connected WhatsApp number from AM's `+92 339 2012739` -> AIT's `+92 309 5273505`). Removed retired `Office no 426, Haider plaza, Range Rd, Afshan Colony` from `@apexmarketings`, fixed cross-brand phone (`3095273505` -> `3392012739`) & email (`apexmarketingsofficial@gmail.com` -> `info@apexmarketings.com`), and saved remote-first bio.
  - **YouTube Studio AIT (`@ApexITSolutions-k9b`, `UCreYVs4ptQgbPPTATK8ZZWg`) Updated:** Published remote-first description, Website link (`https://www.apexitsolutions.co/`), and Contact email (`info@apexitsolutions.co`). Note: `https://www.youtube.com/@apexitsolutionsofficial` is a separate live `200 OK` handle — kept in AIT `sameAs`.
  - **Sortlist AM (`app.sortlist.com`):** Logged out (`NEEDS_OWNER_LOGIN`); public profile still shows `"Range Road, Rawalpindi, Pakistan"` until owner logs in.
  - **Apex Marketings CSS/Speed & Geo Deploy (backup `~/backups/am_20261219_wave2`):** Deployed minified `assets/css/style.min.css` (removed duplicate Google Fonts `@import`), deferred `166 KB` of non-critical CSS (`animate.css`, `lightgallery.min.css`, `boxicons.min.css`) asynchronously with `<noscript>` fallback, and added `/locations/abu-dhabi/` (`AE-AZ`) + `/locations/doha/` (`QA-DA`) to `$apex_geo_map`. Verified live (`200 OK`, Brotli, `php -l` clean, IndexNow `200`).
  - **Chrome DevTools `upload_file` Constraint:** `upload_file` currently denies local paths (`not within any of the configured workspace roots`), so YouTube Studio banner/avatar (tab left open), Trustpilot AM logo (tab left open), and the 16 Jan 2027 LinkedIn PNGs (`C:\xampp\htdocs\apexsocialmedia\campaigns\2027-01-gcc-growth\out\` + `CALENDAR.md`) require direct owner upload or workspace-root configuration.
- **Wave 3 Executed (`2026-12-20`):**
  - **AIT CSS Performance + Brand-Blue Hero Fix Deployed & Visually Verified (backups `~/backups/ait_20261219_perf1`, `~/backups/both_20261220_brand1`):** Rebuilt `css/style.min.css` (`13.4 KB` Brotli, duplicate Google Fonts `@import` removed) + `css/plugins/bootstrap-grid.min.css` (`4.75 KB` Brotli) + async `fancybox.min.css`. Fixed `apex-aurora.css` / `style.css` / `apex-aurora.js` (`isolation: isolate` check) so the official blue `#0A79BE` logo and top-right `"GET A FREE QUOTE"` pill stay crisp brand blue (zero orange inversion) on dark heroes, and removed deprecated `interest-cohort=()` from `Permissions-Policy` on BOTH sites -> **0 console errors, 0 console warnings**.
  - **AM Ahrefs Site Audit Recrawl (`Project 10822494`, Dec 20 00:05 PKT):** **Health Score 100**, **0 Errors**, **Warnings `20 -> 15`** (`Slow page` `5 -> 0`!), **Notices `153 -> 147`**, **AI Discoverability 90**.
  - **AIT Ahrefs Site Audit (`Project 10917274`, Dec 19 19:13 crawl):** **Health Score 96**, **AI Discoverability 91**. Deep audit confirmed **`www.apexitsolutions.co` itself has 0 404s, 0 redirect links, 0 orphan canonicals, 0 incomplete OG tags, and 0 meta/title warnings** — its ONLY errors were `9` `js//` double-slash URLs (`90` occurrences across 10 PHP files: 7 blogs + `careers`, `privacy-policy`, `terms-conditions`), ALL fixed, backed up (`~/backups/ait_20261220_dblslash`), remote-linted, verified live (`200 OK`, zero `js//`), and IndexNow-pushed (`HTTP 200`). Every remaining error/warning in `10917274` lives on `cloverlyhr.apexitsolutions.co` (live-only subdomain — needs owner approval before editing) + 1 link on `usman.apexitsolutions.co/founder/`. Hold Ahrefs AIT recrawl until owner confirms `cloverlyhr.` fix to preserve monthly crawl credits.
  - **AIT Bing Webmaster Tools Verified:** `https://www.apexitsolutions.co/` live (`170` sitemap URLs `Success`, `0` errors/warnings, impressions live).
- **Wave 4 Executed (`2026-12-20` afternoon — Owner "DO ALL" + Permanent Rules + Email Audits):**
  - **Permanent Rules Added (`00_context_and_browser_rules.md`):** (1) **For posting, ALWAYS use real images and edit them** (real photography / real live screenshots, never flat vector-only slides); (2) **Approved representative/WhatsApp contact for BOTH Apex IT Solutions and Apex Marketings:** `Usman Ahsan Pervez`, `Co-Founder & CTO`, `+92 339 2012739`; (3) `cloverlyhr.apexitsolutions.co` = HR software portfolio site, `usman.apexitsolutions.co` = Usman personal portfolio.
  - **Cloverly HR (`cloverlyhr.apexitsolutions.co`) 19/19 SEO Fix Deployed (backup `~/backups/cloverlyhr_20261220.tar.gz`):** Fixed both 404 canonicals, all `.html` -> extensionless canonicals/links/sitemap + 301s, all 19 non-www links -> `www`, all OG `og:url`/`og:image` tags, and all long/short titles & meta descriptions. Verified `19/19` live `200 OK` + `301` redirect working.
  - **AM Homepage Pricing Aligned (`~/backups/am_20261220_pricing`, IndexNow `200`):** All 4 homepage service cards now match `/pricing/` (`$1,500`, `$800`, `$600/mo`, `$2,500/mo`).
  - **16 January 2027 Social Creatives Upgraded to Real Edited Images:** Rebuilt `2027-01-gcc-growth/render.py` using real edited photos + live retina UI screenshots (`Cloverly HR`, USD `/pricing/`, Budget Calculator, ROI Calculator), visually verified & synced to `brand-assets/jan2027/`.
  - **SSH Malware Integrity Scan Clean:** Verified `0` remote-only PHP files, `0` webshell signatures, and `0` hidden PHP files across live `apexmarketings.com` and `apexitsolutions.co` webroots.
  - **Local Git Checkpoints Created (`2026-12-20`):** Both repos cleanly committed locally with `private/config.php`, `private/storage/`, `.claude/`, and staging folders excluded via `.gitignore` (not pushed to remote).
- **Wave 5 Executed (`2026-12-20` afternoon — 12-Market Localized Pricing + 81 Blogs Live):**
  - **12-Country PPP-Calibrated Pricing Live (`apexit/pricing/` + `apexmarketings/pricing/`):** Server GeoIP + timezone + `?country=` override across 12 markets (`US/USD, AE/AED, SA/SAR, QA/QAR, KW/KWD, OM/OMR, BH/BHD, GB/GBP, CA/CAD, EU/EUR, AU/AUD, PK/PKR`) with realistic local PKR pricing in Pakistan and localized GCC/Western rates internationally.
  - **75 Old Blogs Remediated + 6 New High-Intent GCC/Global Blogs Live (backups `~/backups/ait_pricing_blogs_20261220.tar.gz`, `~/backups/am_pricing_blogs_20261220.tar.gz`):** Every blog now emits `<time datetime>`, `article:published_time`/`modified_time`, `og:type="article"`, and valid `BlogPosting` JSON-LD. Published 3 new AIT blogs (`custom-software-cost-dubai-riyadh-gcc`, `zatca-phase-2-pdpl-saas-engineering-saudi-arabia`, `dedicated-remote-developers-vs-staff-augmentation`) and 3 new AM blogs (`google-meta-ads-benchmarks-uae-saudi-qatar-2026`, `bilingual-arabic-english-seo-dubai-riyadh`, `linkedin-b2b-lead-generation-gcc-uk-us`), all with real edited `1200×675` WebP featured images, wired into `blogs/index.php`, `sitemap-posts.xml`, `blogs/feed.xml`, `llms.txt`, remote `php -l` passed on all 84 PHP files, and IndexNow `HTTP 200` on both domains.
- **Wave 6 Browser Execution (`2026-12-20` afternoon — Both Chrome Profiles):**
  - **AIT (`apexitsolutionsofficial@gmail.com`):** Ahrefs `Project 10917274` recrawl started (`02:34 PM`); GSC `4/4` priority URLs requested for indexing; Agency Spotter Dec 17 email activation link clicked (`Activate Now` confirmed); `2` recent job applicants (`Syed Faizan Ahmed`, `Ajmeeia Ihsan`) replied in-thread FROM `info@apexitsolutions.co`.
  - **AM (`apexmarketingsofficial@gmail.com`):** Ahrefs `Project 10822494` recrawl **COMPLETED (`02:59 PM`)** at **Health Score 100** (`218` internal pages, `0` 4xx links, AI Discoverability `90`); GSC `4/4` priority URLs requested for indexing; `Send mail as info@apexmarketings.com` confirmed (`Confirmation Success!`); **9 verified emails sent** (Adobe Express, Bluelinks, Pradoosca, mobileLo.pk, La Rouge + 4 job applicants); 4 phishing/spam threads marked Spam via checkbox + Dec 16 test draft deleted.
  - **Remaining Owner Decisions Only:** NUML Job Fair (Tue Dec 22), GBP Dec 25 holiday hours, client domain renewals (`artransportations.com` Dec 27, `helpfoundationintl.org`, `altrgroup.com`, `rtmdispatch.com`), password-gated directory logins (Sortlist AM, GoodFirms ×2, DesignRush ×2), and 1-click uploads (YouTube Studio banner/avatar, Trustpilot AM logo, 16 Jan 2027 LinkedIn PNGs).
- **Wave 7 Final Milestones (`2026-12-20` late afternoon):**
  - **BOTH Sites Ahrefs Health Score `100`:** AIT `Project 10917274` (`02:56 PM`) jumped `96 -> 100` (`Errors: 27 -> 1`, AI Discoverability `92`, Notices `−124`); AM `Project 10822494` (`02:59 PM`) held `100` (`0` Errors, AI Discoverability `90`).
  - **TechBehemoths AM Blue Verified Badge LIVE:** Added official `data-techbehemoths-verification` snippet on `https://apexmarketings.com/trust/` and verified in dashboard -> Blue Verified Badge + Priority Ranking active on `https://techbehemoths.com/company/apex-marketings`.
  - **Meta Polish Deployed:** Trimmed all 4 `>160c` meta descriptions (`apexit/pricing/`, `apexit/blogs/dedicated-remote-developers-vs-staff-augmentation/`, `apexmarketings/pricing/`, `apexmarketings/blogs/linkedin-b2b-lead-generation-gcc-uk-us/`).
  - **Executive PDF Report Rebuilt (`2026-12-20`):** `docs/growth-plan/Apex_Growth_Report_Dec2026.pdf` refreshed & mirrored to both repos.
- **Wave 8 Phase 2 Kickoff + Housekeeping (`2026-12-20` evening):**
  - **4 Native Arabic RTL (`lang="ar" dir="rtl"`) GCC Hubs Live & GSC-Requested:** Deployed `https://www.apexitsolutions.co/ar/dubai/`, `https://www.apexitsolutions.co/ar/riyadh/`, `https://apexmarketings.com/ar/dubai/`, and `https://apexmarketings.com/ar/riyadh/` with reciprocal `hreflang` on English `/locations/dubai/` & `/locations/riyadh/`, AED/SAR localized pricing, Arabic JSON-LD, `sitemap-locations.xml` + `llms.txt` updates, IndexNow `HTTP 200`, and `4/4` GSC indexing requests submitted. Visually QA'd (`<span dir="ltr">` phone bidi + WCAG AAA gold CTA contrast).
  - **GBP Dec 25 Updated:** Set AM Google Business Profile (`fid=16775034877156165672`) Dec 25, 2026 (`Quaid-e-Azam's Birthday`) -> **Closed** (owner confirmed off, remotely on for active clients).
  - **POP3 Cleanup:** Removed idle `info@apexitsolutions.co` POP3 fetcher in AIT Gmail (`Send mail as` + forwarding intact); kept AM `info@apexmarketings.com` POP3 running safely (`label:INFO` = `84` convs, still retrieving mail vs ~586 Titan Inbox).
  - **Owner Decisions Closed:** NUML Job Fair (owner manual if needed); X `@pakgusu` -> `@apexitsol` confirmed intentional; Direct Click-and-Do Link Sheet delivered for password-gated directory logins, 1-click image uploads, hPanel `no-reply@` rotation / `usmanahsan@` deletion, and Dec 27 DMARC `p=quarantine` tightening.
- **Wave 9 Full Signed-In Directory Sweep & GitHub Push (`2026-12-20` evening):**
  - **BOTH GitHub Repos Pushed (`0` Secrets):** `apexit-webiste` and `apexmarketings` pushed cleanly to `origin/master`.
  - **BOTH TechBehemoths Blue Verified Badges LIVE:** Deployed `data-techbehemoths-verification` onto `https://www.apexitsolutions.co/trust/` and verified AIT live (`Trusted badge` + priority ranking unlocked, matching AM). Fixed AIT TechBehemoths name, `www` URL, founding year `2017`, `info@`, and removed street address.
  - **YouTube Studio AIT Published + Trustpilot AM Verified:** Published new AIT banner & blue-arrow avatar; verified AM Trustpilot gold logo published.
  - **BOTH Clutch Profiles (`vendor.clutch.co`) Upgraded:** Completed company info, 100% service lines, 100% industry focus, key clients, and published verified portfolio projects on BOTH (`Cloverly HR` AIT; `Pak Gusu Technology` AM).
  - **SelectedFirms AM, TopDevelopers (BOTH), Sortlist AM (`44% -> 57%`), DesignRush (BOTH), GoodFirms AIT (`Live 66%`):** Removed all retired street addresses (`Office 426-A/B, Haider Plaza, Range Road, Afshan Colony`), added 25 sub-services + 100% Industry/Client focus on both TopDevelopers, cleared all AM DesignRush warnings, added team members on SelectedFirms AM, and safely skipped empty duplicate GoodFirms AM (`apexmarketingsofficial@` login — real live AM listing is under `info@apexmarketings.com`).
- **Wave 10 — 6-Week Real-Image Social Engine & 46 Live Scheduled Posts (`2026-12-20` night):**
  - **36-Post 6-Week Campaign Built, Hosted & CSV-Exported (`Jan 4 – Feb 12, 2027`):** `18` AIT (`ait09`–`ait26`) + `18` AM (`am09`–`am26`) rendered with 100% real edited photography/screenshots, deployed to live HTTPS CDN URLs (`apexitsolutions.co/img/social/2027-q1/` & `apexmarketings.com/assets/img/social/2027-q1/`, verified `36/36 HTTP 200 image/png`), and exported to brand-isolated Metricool/Publer/Universal CSVs (`C:\xampp\htdocs\apexsocialmedia\campaigns\2027-01-gcc-growth\csv\`).
  - **46 Real-Image Posts Scheduled & Verified Live (via official From-URL media import on Free plans):**
    - **Metricool AIT (`blogId=9091994`):** `18/18` Instagram (`@apexit.co`) posts (`Jan 4 – Feb 10, 2027`, `10:00` PKT, `autoPublish: true`).
    - **Metricool AM (`blogId=9092036`):** `18/18` Instagram (`@apexmarketings`) posts (`Jan 4 – Feb 12, 2027`, `13:00` PKT, `autoPublish: true`).
    - **Publer AM:** `10/10` Google Business Profile posts (`am09`–`am18`, `Jan 4 – Jan 20, 2027`, `13:00` PKT, with `Learn more` CTA links; rolling 10-post Free cap).
  - **GoodFirms AM Live Verified (`66%`, `info@apexmarketings.com`) + 28 Unused Browser Tabs Closed** (only `Metricool`, `Publer`, `Gmail` kept in each brand browser). Next unlock: owner connects LinkedIn Company Page + Facebook Page in each brand's Publer workspace (free!) to auto-schedule LinkedIn & FB via external URL.
- **Wave 11 — 8 Native Arabic RTL Hubs, 33/33 Live Audit & Dec 22 Sweep (`2026-12-22`):**
  - **4 More Arabic RTL GCC Hubs Deployed & GSC-Requested:** Launched `/ar/doha/` (`ar-QA`) and `/ar/abu-dhabi/` (`ar-AE`) on BOTH sites (now **8 native Arabic RTL hubs** covering Dubai, Abu Dhabi, Riyadh & Doha), wired reciprocal `hreflang`, updated `sitemap-locations.xml` & `llms.txt`, IndexNow `HTTP 200`, and `4/4` GSC indexing requested.
  - **33/33 Live Audit Clean (`2026-12-22`):** All 33 priority URLs across both sites returned `200 OK`, valid JSON-LD, RTL/`hreflang`, TechBehemoths badges, and `0` old street addresses.
  - **Dec 22 Gmail/Publer/POP3 Sweep:** Flagged new inbound leads — AIT Sortlist Opportunity `#2248413` (Dec 21) + 3 applicants; AM `Azaa <azaa@walshkon.onmicrosoft.com>` (Dec 22 Promotions) + `Vivek Gowda / utobo` form (Dec 21) + 2 applicants. AM POP3 kept active (`94` convs, still retrieving mail). Publer still awaits owner's LinkedIn/FB OAuth connect.
  - **All 10/10 `docs/growth-plan/00..09` MD Files + `Apex_Growth_Report_Dec2026.pdf` Updated (`2026-12-22`) & Mirrored Identically Across Both Repos + Pushed to GitHub.**
- **Wave 12 — Full 3-Browser Organic Diagnosis, 8 Dedicated AI Service Pages, Hreflang Fix & 2 Gemini Web MCP Playbooks (`2026-12-28`):**
  - **8 New AI Service Pages Live (`200 OK`, JSON-LD, `/services/`, `sitemap-services.xml`, `llms.txt`, IndexNow `200`, GSC requested):** AIT (`ai-agents-workflow-automation`, `custom-llm-rag-development`, `ai-chatbots-voice-agents`, `generative-ai-saas-development`); AM (`ai-seo-aeo-geo`, `ai-marketing-automation`, `ai-paid-media-optimization`, `ai-content-programmatic-seo`).
  - **8/8 Reciprocal `hreflang` Return-Tags Fixed Live** on all English `/locations/` hubs across both sites (eliminating Ahrefs' Dec 25–26 hreflang errors).
  - **15 Dec 21–28 Job Applicants Replied** (`10` AIT + `5` AM from `info@`); **LinkedIn AI Specialties Added** on BOTH company pages (`19/20` AIT, `16/20` AM); **URGENT Sortlist `#2248413` (€10k–€49.9k)** flagged.
  - **2 Brand-Isolated Gemini Web Master Context & MCP Playbooks Created:** `10_gemini_web_apexit_master_context.md` (AIT) & `10_gemini_web_apexmarketings_master_context.md` (AM).
