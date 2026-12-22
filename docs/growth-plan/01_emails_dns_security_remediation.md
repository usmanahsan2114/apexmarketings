# 01 — Emails, DNS & Anti-Spam Remediation Plan

> **Audit Date:** `2026-12-13` | **Last Updated:** `2026-12-22`  
> **Current State (`2026-12-22` — supersedes Dec 13 interim items below):** Both SMTP senders (`no-reply@apexitsolutions.co` & `no-reply@apexmarketings.com`), Titan → Gmail forwarding, Gmail `"Send mail as info@"` default aliases, and `INFO` label/filter routing are **100% live & verified**. SSH malware scan (`2026-12-20`) confirmed **0 remote-only PHP / 0 webshells**. Idle AIT POP3 importer removed (`2026-12-20`); AM POP3 check ongoing. Remaining owner security hygiene: rotate AM `no-reply@` SMTP password in hPanel, back up & delete `usmanahsan@apexitsolutions.co`, tighten DMARC `p=none` → `p=quarantine` after Dec 27, and optionally add free Cloudflare Turnstile keys. See `06` & `07` for live status.

---

## 1. Critical Root Cause & Resolution Status: Hostinger & Titan Abuse Notices (`Dec 11–12`)

> [!IMPORTANT]
> **Verified Live Emails Read in `apexitsolutionsofficial@gmail.com` (`2026-12-13`):**
> - **Titan Abuse Desk (`Dec 11`, Request `1471112`):** *"As requested, domain `apexmarketings.com` is activated successfully."* (**No suspension block remains.**)
> - **Hostinger Support (`Dec 11`, `Annisa`):** Confirmed spam complaints originated from website form submissions, strongly recommended adding CAPTCHA/anti-spam protection, and confirmed **`apexmarketings.com` is now eligible for `Free Business Email` (`Rs. 0.00/mo`)** under your Hostinger Unlimited account (`Emails -> Claim Free Email`).

### Immediate Code Fix — DEPLOYED & VERIFIED LIVE (`2026-12-13`)
1. **[x] Server-Side Anti-Spam Hardening Live (`private/mail.php`, `include/footer_shared.php`, `subscribe/index.php` on both sites):**
   - Added HMAC-signed form render timestamp (`_apex_ts`) blocking blind direct POSTs and instant `<2s` bots without requiring PHP sessions (`apex_time_field()` + `apex_time_ok()`).
   - Added high-precision spam content filter (`apex_spam_check()`) blocking Telegram/shortener scam URLs (`telegra.ph`, `t.me/`), `$50,000,000` scams, rotating fake `team.*.co` lead bots, `>= 3` URL payloads, and gibberish — safely logging blocked bots to `private/storage/spam-blocked.log` while passing legitimate Dubai/USA RFPs cleanly (`6/6` unit tests passed).
   - Added **Autoresponder Abuse Shield (`AUTORESPONDER_REQUIRE_TURNSTILE => true`)**: autoresponders are now suppressed automatically until Cloudflare Turnstile keys are added in `private/config.php`, preventing bots from ever emailing strangers again.
   - Added auto-activating **Cloudflare Turnstile** widget & server verifier (`apex_turnstile_field()` + `apex_turnstile_check()`) — activates immediately when `TURNSTILE_SITE_KEY` & `TURNSTILE_SECRET_KEY` are added to `private/config.php`.

---

## 2. Apex IT Solutions (`apexitsolutions.co`) — Email & DNS Status

### Verified Good News
- Email plan is **`Titan Free`** attached to your active **Unlimited Web Hosting** plan — **Expires `2028-11-12` (Auto-renewal ON)**. It is **NOT** on the expiring Business plan (`2026-12-16`).
- All **`15 / 199` mailboxes are Active** inside Titan Control Panel:
  - Website-required mailboxes: `info@apexitsolutions.co` (Admin, 108 MB), `no-reply@apexitsolutions.co` (0 MB), `jobs@apexitsolutions.co` (42 MB).
  - Team/project mailboxes: `hamzakhan@`, `salmansaeed@`, `usmanahsan@`, `sohaib@`, `steve@`, `jordan@`, `nick@`, `bilal@`, `ehtesam@`, `cloverly@`, `course@`, `figma@`.

### Exact Issues to Fix (`apexitsolutions.co` — DNS on Namecheap)

| Record / Item | Current Live State (`2026-12-13`) | Required Fix |
|---|---|---|
| **MX** | `10 mx1.titan.email`, `20 mx2.titan.email` (**VERIFIED** in Titan) | Keep as-is |
| **SPF (`TXT @`)** | `"v=spf1 include:spf.titan.email ~all"` (**VERIFIED** in Titan) | Keep as-is *(optionally remove unused old `"db799ebebcd5019fd41e67f936758ee2"` Hostinger Email TXT once confirmed no longer needed)* |
| **DKIM** | **[x] `VERIFIED` in Titan (`2026-12-13 18:02 GMT+5`)** — Added `TXT` `titan3._domainkey` in Namecheap; Titan status upgraded from *"poor"* to **`"Your email reputation is good."`** | Done! |
| **DMARC (`TXT _dmarc`)** | **[x] LIVE (`2026-12-13`)** — `v=DMARC1; p=none; rua=mailto:info@apexitsolutions.co` verified on `8.8.8.8` | Tighten to `p=quarantine` after 14 days |
| **GSC Domain TXT** | **[x] LIVE & VERIFIED (`2026-12-13`)** — `google-site-verification=F7zgbDhj1jGLF2PY8_y9fCahABrpfbEpP0mORSwJ9t8` auto-verified `sc-domain:apexitsolutions.co` | Done! |
| **Website SMTP (`private/config.php`)** | **[x] VERIFIED LIVE (`2026-12-13`)** — Reset `no-reply@apexitsolutions.co` password in Titan, enabled **"Third-party email access (Enable Titan on other apps)"**, updated production `private/config.php`, verified **`auth: true`** and **live test email delivered (`sent_test_email: true`)** to `info@apexitsolutions.co`! | Done! (Deliver new password privately to user; never store in `.md`/Git) |

---

## 3. Apex Marketings (`apexmarketings.com`) — Email & DNS Status

### Forensic Root Cause & Live Progress (`2026-12-13`)
- **`2026-11-13` (`Hosting addon or parked domain removed`):** Automatically deleted 7 DNS records (`MX`, `SPF`, `titan1._domainkey`, GSC TXT, etc.).
- **[x] Complete Email DNS Restored & LIVE on `8.8.8.8` (`2026-12-13`):**
  - `MX`: `10 mx1.titan.email`, `20 mx2.titan.email`
  - `TXT @` (SPF): `"v=spf1 include:spf.titan.email ~all"`
  - `TXT titan1._domainkey` (DKIM): exact original Titan RSA key recovered from Nov 13 Hostinger DNS History (`v=DKIM1; k=rsa; p=MIGfMA0G...`)
  - `TXT _dmarc`: `"v=DMARC1; p=none; rua=mailto:info@apexmarketings.com"`
- **Exact Titan Ownership & Lock Diagnosis (`2026-12-13`):**
  - Both websites (`apexitsolutions.co` & `apexmarketings.com`) are hosted on `apexitsolutionsofficial@gmail.com`'s Hostinger account (`1011280706`, Unlimited `hostingId: 62847800`), which currently lists **`0`** email plans for `apexmarketings.com`.
  - Clicking `Claim FREE email` inside `apexmarketings.com` Website Dashboard -> Emails returns **`HTTP 422 ERR_DOMAIN_ALREADY_IN_USE`**.
  - Meanwhile, live SSH SMTP test proved **`no-reply@apexmarketings.com` STILL AUTHENTICATES (`auth: true`)** on `smtp.titan.email:465`, and sending fails ONLY with **`554 5.7.1 Sender address rejected: Domain Verification pending`**.

### Remaining 2-Minute Step (`apexmarketings.com`)
1. Message **Hostinger Live Support** inside `apexitsolutionsofficial@gmail.com`'s hPanel (`customerId: 1011280706`, `hostingId: 62847800`) to release the stale `ERR_DOMAIN_ALREADY_IN_USE` / Titan binding for `apexmarketings.com` (or re-attach the existing Titan email order after Titan Abuse Desk ticket `1471112` reactivation) and trigger domain verification.
2. *(Alternative check if email was originally created under `apexmarketingsofficial@gmail.com`'s separate Hostinger login)*: sign into `hpanel.hostinger.com/emails` inside `apexmarketingsofficial@gmail.com`'s browser and click **Check again / Verify** in Titan (`MX`, `SPF`, `titan1._domainkey` DKIM, and `_dmarc` are ALL already live on `8.8.8.8`!).
3. Re-run `send_am_test_email.py` via SSH to confirm `AM_SEND_OK` (`554` cleared) and verify inbox delivery to `info@apexmarketings.com`!
