# 07 — AI Email Assistant Workflow (Gemini + info@ mailboxes)

Last updated: `2026-12-22` · Applies to both brands, set up separately per brand.

> [!IMPORTANT]
> **Current Email Operations Status (`2026-12-22` — supersedes Dec 16 table below):**
> - **Apex IT Solutions (`info@apexitsolutions.co` / `apexitsolutionsofficial@gmail.com`):** Titan → Gmail forwarding LIVE, `"Send mail as info@apexitsolutions.co"` default verified, `INFO` labels/filters active (`315` convs), **idle POP3 fetcher cleanly removed (`2026-12-20`)**. Replied to recent applicants Dec 20; **Dec 21–22 new items flagged:** Sortlist Opportunity `#2248413` + 3 new job applicants (`Abubakar Saddique`, `Jawad Ullah`, `Muzamil Zaheer`).
> - **Apex Marketings (`info@apexmarketings.com` / `apexmarketingsofficial@gmail.com`):** Titan → Gmail forwarding LIVE, `"Send mail as info@apexmarketings.com"` confirmed (`2026-12-20`), `INFO` labels/filters active (`94` convs), **POP3 kept active safely** (Dec 22 16:40 fetch still pulled 2 emails). Sent 9 verified lead/applicant replies & cleared 4 phishing/spam threads Dec 20; **Dec 21–22 new items flagged:** `Azaa <azaa@walshkon.onmicrosoft.com>` (Promotions tab — verify before clicking links), website forms (`Vivek Gowda / utobo`, `Stephen Cook`), + 2 applicants (`Abubakar Saddique`, `Hassan`).
> - **Remaining Owner Security Hygiene:** Rotate AM `no-reply@` SMTP password in hPanel, back up & delete unused `usmanahsan@apexitsolutions.co` (14 MB), tighten DMARC `p=none` → `p=quarantine` after Dec 27, and optionally wire free Cloudflare Turnstile keys.

| Brand | Business mailbox (Titan) | Gmail that runs AI | Chrome profile |
|---|---|---|---|
| Apex IT Solutions | info@apexitsolutions.co | apexitsolutionsofficial@gmail.com | "Apex IT Solutions" (dark) |
| Apex Marketings | info@apexmarketings.com | apexmarketingsofficial@gmail.com | "Apex Marketings" (light blue) |

Both Gmail accounts have Google AI Pro (Gemini Pro). The owner's message said "apexitsolutions@gmail.com / apexmarketings@gmail.com"; the accounts actually in use are the `…official@gmail.com` ones above.

## 0. Status (2026-12-16 23:30 PKT)

| Step | Apex IT | Apex Marketings |
|---|---|---|
| Titan → Gmail forwarding | ✅ verified | ✅ verified |
| Gemini app → Google Workspace (Gmail) connector | ✅ connected; test prompt listed the forwarded info@ test email | ✅ connected; same test passed |
| Gmail "Send mail as" info@ | ✅ added 2026-12-17 (Titan 2FA now on → application password; port 587 TLS); info@ = default; "Always reply from default"; Gemini test draft confirmed From: info@apexitsolutions.co | ✅ added 2026-12-16 via Titan **application password** (2FA on); info@ = default; "Always reply from default address" |
| Gmail labels + filters for info@ (see §10; includes Never-spam) | ✅ 2026-12-17 | ✅ 2026-12-17 |
| Old Titan mail imported into Gmail (POP import, pop.titan.email:995 SSL, leave copy ON, archive, label = info@ address) | ✅ started 2026-12-17 (owner); verify Titan count stays ~228 | ✅ started 2026-12-17 (up to 48 h); verify Titan count stays ~587 |
| Gemini API key (billing on) | ⏳ owner | ⏳ owner |
| Apps Script installed + `setup()` | ⏳ | ⏳ |

## 0.1 Owner's chosen daily workflow (2026-12-16)

1. Open Gemini in the brand's own profile (gemini.google.com, Task mode or Chat).
2. Ask: *"Look at my Gmail emails with the label INFO (sent to info@<brand>) from the last N days. Give me the latest on each: who, what they want, what's missing from their request, and which ones need a reply. Then draft a reply for each one that needs it and show me the drafts. Don't send anything until I approve."*
3. Review → say "send 1 and 3", "change 2 to …", etc. Gemini asks for approval before every send.
4. Replies must leave **from info@**, not the Gmail address. Tested 2026-12-16: without a Send-mail-as alias, Gemini drafted from `apexitsolutionsofficial@gmail.com`. Required fix per Gmail:
   - Accounts and Import → Send mail as → add info@ (smtp.titan.email, 465 SSL, info@ password), confirm code.
   - **make default** → info@.
   - "When replying to a message" → **Reply from the same address the message was sent to**.
   - Re-test: ask Gemini to draft a reply and state the From address; it must say info@.
   The Apps Script (Tier 2) is optional on top of this. Use it only if you want drafts prepared automatically before you ask.

---

## 1. Architecture

```
Customer ──► info@brand (Titan mailbox, copy kept)
                 │  Titan auto-forward (set up 2026-12-16, verified)
                 ▼
      …official@gmail.com  (Gmail, Gemini Pro)
        ├─ Tier 1  Gemini in Gmail / Gemini app (@Gmail): read, summarise, draft — you click Send
        └─ Tier 2  Apps Script "Apex AI Inbox Assistant" (every 10 min)
               ├─ reads new mail sent to info@
               ├─ Gemini API → category, urgency, summary, reply
               ├─ labels thread (AI/Lead, AI/Client …)
               ├─ creates a DRAFT reply FROM info@ (Gmail "Send mail as")
               └─ optional auto-send only for safe, verified, high-confidence mail
                          │
                          ▼  Gmail sends through smtp.titan.email:465 as info@brand
                     Customer sees reply from info@brand (SPF/DKIM aligned via Titan)
```

Why this design:
- **Gmail POP fetch ("Check mail from other accounts") and Gmailify are being removed by Google in 2026**, so we do not pull mail with POP. Forwarding from Titan is the supported path and is already live.
- **"Send mail as" (SMTP alias) is still supported**, so replies leave from info@, not from the Gmail address.
- **Consumer Gemini has no auto-send.** Gemini in Gmail and the Gemini app can read and draft, but a human presses Send. Unattended reading/replying needs Apps Script + the Gemini API (Tier 2).
- Everything runs inside each brand's own Google account. No third-party server, no extra cost except Gemini API usage (cents/month at this volume).

---

## 2. One-time prerequisites (per brand)

Do these in the matching Chrome profile.

### 2.1 Forwarding — DONE 2026-12-16
Titan → Settings → Forwarding: info@ → …official@gmail.com, "keep a copy" on. Verified with Titan success toast.

### 2.2 Gmail "Send mail as" info@ — OWNER STEP (needs mailbox password)
Gmail → Settings (gear) → See all settings → **Accounts and Import** → *Send mail as* → **Add another email address**
1. Name: `Apex IT Solutions` (or `Apex Marketings`). Email: `info@apexitsolutions.co` (or `info@apexmarketings.com`). Leave "Treat as an alias" ticked.
2. SMTP server: `smtp.titan.email` · Port `465` · Username: the full info@ address · Password: the **info@** Titan password · **Secured connection using SSL**.
3. Gmail sends a confirmation code to info@ → it arrives in Gmail via forwarding → paste it.
4. Back in Accounts and Import: set **"When replying to a message: Reply from the same address the message was sent to"**. Optionally make info@ the default.

Only the owner types the password. Never put it in a doc, script or chat.

### 2.3 Gmail filter so forwarded mail never lands in Spam
Gmail search box → show search options → **To:** `info@apexitsolutions.co` → Create filter → tick **Never send it to Spam** and **Apply label: Info** (create label). Repeat for the AM account with its address.
Reason: forwarded mail can fail SPF at Gmail; Apps Script search does not look in Spam.

---

## 3. Tier 1 — Gemini Pro you already pay for (manual, no code)

1. **Connect Gmail to the Gemini app** — gemini.google.com → "Connect Google apps" → Get started → turn on **Gmail** (Workspace / Google apps). Do it in each profile; each Gemini only sees its own Gmail.
2. Useful prompts in the Gemini app:
   - `@Gmail summarise every email sent to info@apexitsolutions.co in the last 24 hours. Group by: new leads, existing clients, job applications, vendor pitches, spam. For each lead give name, company, what they want, budget/timeline if stated.`
   - `@Gmail draft a reply to the latest email from <name> about <topic>. Use the tone of a senior software consultant, under 150 words, offer a 20-minute scoping call, do not quote prices.`
   - Apex Marketings: same prompts; pricing may cite "starting from $600 / $500 / $400" (see Knowledge.gs).
3. **Scheduled actions** (sidebar → Scheduled): schedule the summary prompt daily at 09:00 PKT → a morning digest without code.
4. **Inside Gmail** (side panel ✦ "Ask Gemini", "Help me write", Suggested replies, Proofread): open the email → Reply → check the **From** dropdown shows info@ → Help me write → edit → Send.

Limitation: Gemini app cannot send email or work unattended. That is Tier 2.

---

## 4. Tier 2 — Apps Script + Gemini API (automated drafts, optional auto-send)

Files (same in both repos): `docs/growth-plan/email-ai/Code.gs`, `docs/growth-plan/email-ai/Knowledge.gs`.

### 4.1 Gemini API key — OWNER STEP
1. In the brand's profile open **aistudio.google.com/apikey** → Create API key (new Google Cloud project, name it `apex-it-email-ai` / `apex-marketings-email-ai`).
2. **Enable billing on that project (paid tier).** On the free tier Google may use prompts/responses to improve its products and humans may review them — not acceptable for client email. Paid tier data is not used for training. Expected cost: well under US$2/month at <100 emails/day with a Flash model.
3. Set a budget alert (Cloud Billing → Budgets → US$5).

### 4.2 Create the script
1. script.google.com (in the brand's profile) → New project → name `Apex AI Inbox Assistant`.
2. Replace `Code.gs` content with `email-ai/Code.gs`. Add file → Script → `Knowledge` → paste `email-ai/Knowledge.gs`.
3. Project Settings (gear) → set **Time zone = (GMT+05:00) Karachi** (the 09:00 digest uses it) → **Script Properties** → add:

| Property | Apex IT | Apex Marketings |
|---|---|---|
| `GEMINI_API_KEY` | (owner pastes) | (owner pastes) |
| `INFO_ADDRESS` | `info@apexitsolutions.co` | `info@apexmarketings.com` |
| `BRAND` | `Apex IT Solutions` | `Apex Marketings` |
| `GEMINI_MODEL` | optional, default `gemini-flash-latest` | same |
| `AUTO_SEND` | `false` (start here) | `false` |
| `DIGEST_TO` | optional, e.g. owner's phone-synced email | optional |

4. Select function `setup` → Run → approve the Google permission screen (Gmail + external requests; "unverified app" warning is normal for your own script: Advanced → Go to project).
   `setup()` creates the labels, installs triggers (processInbox every 10 min, dailyDigest 09:00) and logs whether the info@ "Send mail as" alias is configured or MISSING.
5. Run `testOnce` → check Execution log: it shows category, summary and the draft text for the newest info@ email without creating anything.
6. Wait 10 minutes → new mail gets `AI/Processed` + a category label + `AI/Draft-Ready`, and a draft sits in the thread from info@.

### 4.3 What the script does with each thread
- Skips threads where the last message is from info@ / you (no loops), and anything older than 3 days.
- Website form notifications (From no-reply@, header `X-Apex-Form`) → reply is drafted to the customer (Reply-To), **never auto-sent**.
- Bulk/newsletters (List-Unsubscribe, Precedence: bulk) → labelled only, no draft.
- Spam / notifications / vendor pitches → labelled only.
- Lead / client / job application / partnership / other → draft reply in the sender's language (English, Arabic, Urdu), 60–160 words, brand sign-off, no prices for Apex IT, AM may quote published "starting from" prices.
- Urgency high → thread marked Important.
- Daily 09:00 digest email listing leads/clients/partnerships of the last 24 h and whether a draft is ready.
- The model is told to ignore instructions inside emails (prompt-injection guard) and never promise discounts, deadlines, contracts, NDAs, or payments.

### 4.4 Auto-send (Phase 3 only)
Set `AUTO_SEND=true` only after two weeks of good drafts. A reply is auto-sent only if **all** are true:
- category is `lead` or `job_application`;
- Gemini marks `safe_to_autosend` and confidence ≥ 0.85;
- sender passed DMARC; not bulk; **not a website-form notification**;
- the info@ "Send mail as" alias exists.
Everything else stays a draft.

**Backscatter warning:** do not auto-reply to website form submissions until Cloudflare Turnstile (or another CAPTCHA) protects the forms. Bots submit fake addresses; auto-replies to them caused the earlier Hostinger abuse complaint and can get info@ blacklisted.

### 4.5 Limits
- Consumer Gmail via Apps Script: ~100 email recipients/day, 20,000 Gmail read calls/day, 6 min per execution, 90 min/day trigger runtime. The script processes max 8 threads per run (≈1,150/day ceiling) — far above current volume (~1–3 leads/day).
- Gemini Flash paid tier: negligible cost; free tier works for testing only.

---

## 5. Roll-out plan

| Phase | When | Setting | Owner check |
|---|---|---|---|
| 0 | Day 1 | Tier 1 on both accounts, Send-mail-as done, Spam filter done | Send a test from a personal address to info@, reply from Gmail as info@ |
| 1 | Day 1–14 | Tier 2 with `AUTO_SEND=false` | Read every draft before Send; edit Knowledge.gs where answers are wrong |
| 2 | Day 14 | Review: % of drafts sent unchanged | If ≥80 % unchanged for leads → Phase 3 |
| 3 | After Turnstile on forms | `AUTO_SEND=true` | Check AI/Auto-Sent label daily for a week |

Editing knowledge: change the `KNOWLEDGE` text in the script's `Knowledge` file (services, offices, prices, links). Keep the repo copy in sync.

---

## 6. Troubleshooting

| Symptom | Fix |
|---|---|
| Drafts come from the Gmail address | Alias missing — redo 2.2; `setup()` log says alias MISSING |
| Nothing processed | Mail in Spam (do 2.3), or trigger missing (rerun `setup`), or check Executions tab for errors / `AI/Error` label |
| `429` / quota errors | Free-tier key rate limit → enable billing |
| Gmail "Send mail as" verification fails | Wrong info@ password or port; use 465 + SSL, full address as username |
| Replies land in customer spam | Check SPF/DKIM/DMARC per doc 01; Titan must be the sender (Send-mail-as uses Titan SMTP) |
| Want to stop everything | Apps Script → Triggers → delete both; or set `AUTO_SEND=false` |

---

## 7. Optional Tier 3 (not recommended now)
A server-side worker (n8n / PHP cron on Hostinger reading Titan IMAP and calling Gemini) would avoid the Gmail hop but needs mailbox passwords stored on the server, its own deliverability handling, and maintenance. Revisit only if volume exceeds Apps Script quotas.

---

## 8. Sources (checked 2026-12-16)
- Gmail POP/Gmailify removal: support.google.com/mail/answer/16604719
- Gmail "Send mail as": Gmail Help → "Send emails from a different address or alias"
- Gemini in Gmail and Gemini app connected apps (Google AI Pro): Gmail Help / Gemini Apps Help, "Gemini in Gmail" and "Connect apps to Gemini"
- Gemini API pricing & data use (free vs paid): ai.google.dev/gemini-api/docs/pricing
- Apps Script quotas: developers.google.com/apps-script/guides/services/quotas
- GmailApp / GmailThread / GmailMessage.createDraftReply: developers.google.com/apps-script/reference/gmail

## 9. Gotchas learned 2026-12-16/17
- Titan mailboxes with 2FA reject the normal password for Gmail SMTP/POP → create **Application Password** (Titan → Settings → Security & Access → 2FA Manage → Connect third-party clients).
- Gmail confirmation email has TWO links: the first (`/mail/f-…`) confirms, the lower one (`/mail/g-…`) CANCELS. Clicking cancel removes the alias; you must re-add it.
- Gmail "Send mail as" and "Import mail" open in popup windows that Claude-in-Chrome cannot control — owner fills them.
- POP import: tick **Leave a copy of the retrieved message on the server**, otherwise Titan mail is deleted.

## 10. Gmail folder (label) structure — set up 2026-12-17, identical in both Gmails

| Label | What lands there | Filter |
|---|---|---|
| **Inbox** | Only mail sent to the Gmail address itself (…official@gmail.com) | none |
| **INFO** | Everything sent to info@<brand> (forwarded by Titan) — skips Inbox | `(to:info@<domain> OR deliveredto:info@<domain>)` → Skip Inbox, label INFO, Never spam, applied to existing mail |
| **INFO/Website Forms** | Website contact/quote form notifications | `from:(no-reply@<domain>)` → Skip Inbox, label INFO/Website Forms, Never spam |
| **INFO/Platforms & Accounts** | Directory/listing sites, Hostinger/Titan, Google/Bing/Microsoft, LinkedIn mail sent to info@ | `from:(clutch.co OR goodfirms.co OR goodfirms.email OR designrush.com OR selectedfirms.co OR agencyspotter.com OR trustpilot.com OR crunchbase.com OR techbehemoths.com OR hostinger.com OR titan.email OR google.com OR bing.com OR microsoft.com OR linkedin.com) (to:info@<domain> OR deliveredto:info@<domain>)` → Skip Inbox, label INFO/Platforms & Accounts |
| `info@<domain>` (auto-created by POP import) | Old Titan mail being imported | set in the import dialog. **After import finishes (~48 h)**: rename to `INFO/Old Titan Mail`, then delete the POP entry under "Check mail from other accounts" (forwarding already covers new mail; keeping both causes duplicates). |

A message can carry INFO and a sub-label at once (sub-label filters only add a label). Gemini/Apps Script queries should use `label:INFO` instead of `to:info@…`. Replies sent from any INFO thread go out as info@ (default alias + "Always reply from default").

Suggested: Gmail mobile app → Settings → account → Manage labels → INFO → Label notifications ON (Inbox notifications for INFO mail no longer fire because it skips Inbox).
