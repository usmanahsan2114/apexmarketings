<?php
// Server-side GeoIP country detection (Cloudflare / Hostinger / LiteSpeed / URL override)
$am_valid_countries = ['US','AE','SA','QA','KW','OM','BH','GB','CA','EU','AU','PK'];
$am_q_country = strtoupper(trim($_GET['country'] ?? ''));
$am_hdr_country = strtoupper(trim(
    $_SERVER['HTTP_CF_IPCOUNTRY']
    ?? $_SERVER['GEOIP_COUNTRY_CODE']
    ?? $_SERVER['HTTP_X_COUNTRY_CODE']
    ?? ''
));
$am_eu_set = ['DE','FR','NL','ES','IT','IE','BE','AT','SE','DK','FI','NO','CH','PT','PL','CZ','GR','LU'];
if (in_array($am_hdr_country, $am_eu_set, true)) { $am_hdr_country = 'EU'; }
$am_server_country = in_array($am_q_country, $am_valid_countries, true)
    ? $am_q_country
    : (in_array($am_hdr_country, $am_valid_countries, true) ? $am_hdr_country : '');
?>
<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
  <?php
  $seo_title = "Digital Marketing Pricing by Country (2026) | Apex Marketings";
  $seo_desc = "Localized 2026 digital marketing, SEO, Google Ads, Meta Ads & social media retainers across USA, UAE, Saudi Arabia, Qatar, Kuwait, UK, Canada, Europe, Australia & Pakistan. Zero ad-spend markup.";
  ?>
  <?php include_once('../include/head1.php'); ?>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "BreadcrumbList",
        "@id": "https://apexmarketings.com/pricing/#breadcrumb",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://apexmarketings.com/"},
          {"@type": "ListItem", "position": 2, "name": "Pricing", "item": "https://apexmarketings.com/pricing/"}
        ]
      },
      {
        "@type": "FAQPage",
        "mainEntity": [
          {
            "@type": "Question",
            "name": "Why does Apex Marketings show different prices for each country?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "We calibrate retainers to local market economics and channel complexity. Local Pakistani businesses receive competitive PKR pricing, while UAE, Saudi Arabia, Qatar, Kuwait, UK, US, Canadian, European, and Australian brands receive transparent rates in their native currency—typically 40% to 60% below onshore agencies with zero markup on ad spend."
            }
          },
          {
            "@type": "Question",
            "name": "Is advertising spend included in the monthly management retainer?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "No. Your Google Ads, Meta Ads, and LinkedIn ad spend is billed directly to your own corporate payment card inside your own ad accounts with 0% agency markup."
            }
          },
          {
            "@type": "Question",
            "name": "Which currencies and payment methods do you accept?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "We invoice in USD, AED, SAR, QAR, KWD, OMR, BHD, GBP, CAD, EUR, AUD, and PKR via Wise Business, direct SWIFT wire, Stripe corporate cards, or Pakistani bank transfer (IBFT)."
            }
          },
          {
            "@type": "Question",
            "name": "Who owns our ad accounts, pixels, and analytics data?",
            "acceptedAnswer": {
              "@type": "Answer",
              "text": "You retain 100% ownership of your Meta Business Manager, Google Ads accounts, Google Analytics 4 properties, and Tag Manager containers from day one."
            }
          }
        ]
      }
    ]
  }
  </script>
  <style>
    .am-geo-bar {
      display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;
      background: #141414; border: 1px solid rgba(230,173,2,0.35); border-radius: 16px;
      padding: 18px 24px; margin-bottom: 32px;
    }
    .am-geo-info { display: flex; flex-direction: column; gap: 4px; text-align: left; }
    .am-geo-badge {
      font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.14em; color: #e6ad02;
    }
    .am-geo-note { font-size: 14px; color: #cbd5e1; margin: 0; }
    .am-geo-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .curr-btn {
      background: rgba(255,255,255,0.05); border: 1px solid #333; color: #bbb; font-weight: 600;
      font-size: 13px; padding: 7px 14px; border-radius: 999px; cursor: pointer; transition: all 0.2s ease;
    }
    .curr-btn:hover { border-color: #e6ad02; color: #fff; }
    .curr-btn.active { background: #e6ad02; border-color: #e6ad02; color: #111; box-shadow: 0 4px 14px rgba(230,173,2,0.35); }
    .am-country-select {
      background: #1e1e1e; color: #fff; border: 1px solid rgba(230,173,2,0.5); border-radius: 999px;
      padding: 7px 16px; font-size: 13px; font-weight: 600; cursor: pointer;
    }
    .pricing-grid {
      display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; margin: 28px 0 40px;
    }
    @media (max-width: 1024px) { .pricing-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 680px) { .pricing-grid { grid-template-columns: 1fr; } }
    .price-card {
      background: #161616; border: 1px solid #282828; border-radius: 14px; padding: 28px;
      display: flex; flex-direction: column; justify-content: space-between;
      transition: transform 0.2s, border-color 0.2s; position: relative;
    }
    .price-card:hover { transform: translateY(-4px); border-color: #e6ad02; }
    .price-card.featured {
      border: 2px solid #e6ad02; background: linear-gradient(180deg, rgba(230,173,2,0.08), #161616 55%);
    }
    .badge-feat {
      position: absolute; top: -12px; right: 20px; background: #e6ad02; color: #111;
      font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 999px;
      text-transform: uppercase; letter-spacing: 1px;
    }
    .price-amount { font-size: 34px; font-weight: 700; color: #fff; margin: 14px 0 4px; }
    .price-period { font-size: 13px; color: #999; }
    .feature-list { list-style: none; padding-left: 0; margin: 20px 0 24px; font-size: 14px; color: #ccc; line-height: 1.75; }
    .feature-list li::before { content: "✓ "; color: #4ade80; font-weight: bold; }
    .am-card-cta {
      text-align: center; padding: 12px 16px; border-radius: 8px; text-decoration: none;
      display: block; font-weight: 700; font-size: 14px; transition: all 0.2s ease;
    }
    .am-card-cta.dark { background: #1f1f1f; border: 1px solid #444; color: #fff; }
    .am-card-cta.dark:hover { border-color: #e6ad02; color: #e6ad02; }
    .am-card-cta.gold { background: #e6ad02; color: #111; }
    .am-card-cta.gold:hover { background: #ffd038; color: #111; }
  </style>
</head>
<body>
  <div class="cs-preloader cs-center">
    <div class="cs-preloader_in">
      <img src="../assets/img/icons/apexlogo.svg" alt="Apex Marketings logo preloader" class="cs-preloader_img" width="400" height="400" decoding="async" loading="eager" />
    </div>
  </div>
  <?php include_once('../include/header1.php'); ?>

  <div class="cs-page_heading cs-style1 cs-center text-center cs-bg" style="height: 320px; background-color: #111;">
    <div class="container">
      <div class="cs-page_heading_in">
        <h1 class="cs-page_title cs-font_50 cs-white_color">Transparent Marketing Pricing</h1>
        <p class="cs-white_color" style="opacity:0.82;max-width:700px;margin:12px auto 0;font-size:16px;">
          Localized Starting Retainers Across 12 Markets. Zero Ad-Spend Markup. 100% Account Ownership.
        </p>
        <ol class="breadcrumb" style="background:transparent;justify-content:center;color:rgba(255,255,255,0.7);font-size:14px;margin-top:14px;">
          <a href="../">Home</a> <span style="opacity:0.5;margin:0 8px;">/</span>
          <span aria-current="page">Pricing</span>
        </ol>
      </div>
    </div>
  </div>

  <section class="cs-spacing">
    <div class="container" style="padding-top: 50px; padding-bottom: 60px;">

      <!-- 12-Market Localized Country & Currency Selector -->
      <div class="am-geo-bar" role="region" aria-label="Country and currency pricing selector">
        <div class="am-geo-info">
          <span class="am-geo-badge" id="am-market-badge">Showing Pricing For: United States (USD)</span>
          <p class="am-geo-note" id="am-market-note">Zero ad-spend markup · 100% client ownership of Google Ads, Meta &amp; GA4 · Wise/Stripe USD invoicing.</p>
        </div>
        <div class="am-geo-controls">
          <button type="button" class="curr-btn active" data-country="US">USA (USD)</button>
          <button type="button" class="curr-btn" data-country="AE">UAE (AED)</button>
          <button type="button" class="curr-btn" data-country="SA">Saudi (SAR)</button>
          <button type="button" class="curr-btn" data-country="GB">UK (GBP)</button>
          <button type="button" class="curr-btn" data-country="PK">Pakistan (PKR)</button>
          <select id="am-country-select" class="am-country-select" aria-label="Choose your country for localized marketing pricing">
            <option value="US">United States — USD ($)</option>
            <option value="AE">United Arab Emirates — AED</option>
            <option value="SA">Saudi Arabia — SAR</option>
            <option value="QA">Qatar — QAR</option>
            <option value="KW">Kuwait — KWD</option>
            <option value="OM">Oman — OMR</option>
            <option value="BH">Bahrain — BHD</option>
            <option value="GB">United Kingdom — GBP (£)</option>
            <option value="CA">Canada — CAD (CA$)</option>
            <option value="EU">Europe — EUR (€)</option>
            <option value="AU">Australia — AUD (A$)</option>
            <option value="PK">Pakistan — PKR (Rs)</option>
          </select>
        </div>
      </div>

      <!-- 6 Localized Service Pricing Cards -->
      <div class="pricing-grid">

        <!-- Card 1: SEO & AEO -->
        <div class="price-card">
          <div>
            <h2 class="cs-font_22 cs-white_color" style="margin-top:0;">SEO &amp; AEO Visibility</h2>
            <p style="font-size:13px;color:#aaa;margin:0;">Technical SEO, Google Business Profile, editorial backlinks &amp; AI Answer Engine Optimization.</p>
            <div class="price-amount" data-tier="seo">$800</div>
            <div class="price-period">per month (starting retainer)</div>
            <ul class="feature-list">
              <li>Full technical SEO &amp; Core Web Vitals remediation</li>
              <li>Keyword &amp; AI search (ChatGPT / Perplexity) intent map</li>
              <li>Schema.org JSON-LD &amp; on-page optimization</li>
              <li>Editorial backlink outreach &amp; local authority citations</li>
              <li>Weekly Looker Studio &amp; GSC KPI reporting</li>
            </ul>
          </div>
          <a href="../quote/?service=SEO+Services" class="am-card-cta dark" data-base-href="../quote/?service=SEO+Services">Get Scoped SEO Quote</a>
        </div>

        <!-- Card 2: Google Ads PPC -->
        <div class="price-card">
          <div>
            <h2 class="cs-font_22 cs-white_color" style="margin-top:0;">Google Ads PPC</h2>
            <p style="font-size:13px;color:#aaa;margin:0;">High-intent Search, Performance Max &amp; Shopping campaigns engineered for qualified leads &amp; ROAS.</p>
            <div class="price-amount" data-tier="gads">$600</div>
            <div class="price-period">per month + your direct ad spend (0% markup)</div>
            <ul class="feature-list">
              <li>Exact-intent campaign &amp; negative keyword architecture</li>
              <li>Server-side GA4, WhatsApp &amp; CRM conversion tracking</li>
              <li>Search, Performance Max &amp; Shopping optimization</li>
              <li>Landing page CRO recommendations &amp; A/B copy tests</li>
              <li>Bi-weekly strategy calls &amp; weekly spend reports</li>
            </ul>
          </div>
          <a href="../quote/?service=Google+Ads+Management" class="am-card-cta dark" data-base-href="../quote/?service=Google+Ads+Management">Get Scoped PPC Quote</a>
        </div>

        <!-- Card 3: Meta Ads -->
        <div class="price-card featured">
          <span class="badge-feat">High Demand</span>
          <div>
            <h2 class="cs-font_22 cs-white_color" style="margin-top:0;">Meta Ads (FB &amp; IG)</h2>
            <p style="font-size:13px;color:#aaa;margin:0;">Full-funnel creative testing, WhatsApp lead flows &amp; Advantage+ scaling for B2B and e-commerce.</p>
            <div class="price-amount" data-tier="mads">$600</div>
            <div class="price-period">per month + your direct ad spend (0% markup)</div>
            <ul class="feature-list">
              <li>Structured creative testing &amp; audience scaling</li>
              <li>Meta CAPI (Conversions API) server-side tracking</li>
              <li>WhatsApp click-to-chat &amp; instant lead qualification</li>
              <li>Full retargeting &amp; abandoned-cart recovery funnels</li>
              <li>100% ownership of Business Manager &amp; ad creatives</li>
            </ul>
          </div>
          <a href="../quote/?service=Meta+Ads+Management" class="am-card-cta gold" data-base-href="../quote/?service=Meta+Ads+Management">Scale Meta Ads</a>
        </div>

        <!-- Card 4: Social Media Management -->
        <div class="price-card">
          <div>
            <h2 class="cs-font_22 cs-white_color" style="margin-top:0;">Social Media Management</h2>
            <p style="font-size:13px;color:#aaa;margin:0;">Consistent brand storytelling, edited photography/video creatives &amp; community growth across 2–3 channels.</p>
            <div class="price-amount" data-tier="smm">$500</div>
            <div class="price-period">per month (2 platforms included)</div>
            <ul class="feature-list">
              <li>Monthly editorial calendar aligned to commercial offers</li>
              <li>Real-image edited graphics, carousels &amp; short reels</li>
              <li>LinkedIn, Instagram, Facebook &amp; X publishing</li>
              <li>Bilingual English / Arabic copy options for GCC</li>
              <li>Monthly engagement &amp; profile-to-lead insights</li>
            </ul>
          </div>
          <a href="../quote/?service=Social+Media+Management" class="am-card-cta dark" data-base-href="../quote/?service=Social+Media+Management">Scope Social Retainer</a>
        </div>

        <!-- Card 5: Full-Service Growth -->
        <div class="price-card">
          <div>
            <h2 class="cs-font_22 cs-white_color" style="margin-top:0;">Full-Service Growth</h2>
            <p style="font-size:13px;color:#aaa;margin:0;">Omnichannel growth retainer uniting SEO/AEO, Google Ads, Meta Ads, social content, and CRO.</p>
            <div class="price-amount" data-tier="full">$2,000</div>
            <div class="price-period">per month (multi-channel retainer)</div>
            <ul class="feature-list">
              <li>Integrated SEO, Paid Search, Paid Social &amp; CRO</li>
              <li>Dedicated senior growth strategist on your account</li>
              <li>Landing page optimization &amp; conversion audits</li>
              <li>Automated WhatsApp &amp; email lead nurture flows</li>
              <li>Weekly executive sprint report &amp; Slack/WhatsApp channel</li>
            </ul>
          </div>
          <a href="../quote/?service=Digital+Marketing+Strategy" class="am-card-cta dark" data-base-href="../quote/?service=Digital+Marketing+Strategy">Book Growth Strategy Call</a>
        </div>

        <!-- Card 6: E-Commerce Growth -->
        <div class="price-card">
          <div>
            <h2 class="cs-font_22 cs-white_color" style="margin-top:0;">E-Commerce Scale Retainer</h2>
            <p style="font-size:13px;color:#aaa;margin:0;">Dedicated performance engine for Shopify, WooCommerce &amp; custom D2C/B2B stores scaling revenue.</p>
            <div class="price-amount" data-tier="ecom">$2,500</div>
            <div class="price-period">per month (full store growth team)</div>
            <ul class="feature-list">
              <li>Google Shopping, Performance Max &amp; Meta Catalog Ads</li>
              <li>Product-page SEO, merchant feed &amp; schema hygiene</li>
              <li>Klaviyo / email &amp; WhatsApp retention automation</li>
              <li>Break-even ROAS, MER &amp; cohort margin tracking</li>
              <li>Checkout CRO &amp; average order value experiments</li>
            </ul>
          </div>
          <a href="../quote/?service=E-Commerce+Services" class="am-card-cta dark" data-base-href="../quote/?service=E-Commerce+Services">Scale E-Commerce Store</a>
        </div>

      </div>

      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <article style="font-size:16px;line-height:1.8;color:#ddd;margin-top:30px;">

            <h2 class="cs-font_36 mb-4 cs-white_color">What Is Included in Every Apex Marketings Retainer</h2>
            <ul style="line-height:1.8;padding-left:20px;margin:20px 0;">
              <li style="margin-bottom:10px;"><strong>Free 30-minute discovery call</strong> to map your unit economics, break-even ROAS, and target CPA.</li>
              <li style="margin-bottom:10px;"><strong>Comprehensive onboarding audit:</strong> Pixels, GA4, Tag Manager, ad creative fatigue, and technical crawl health.</li>
              <li style="margin-bottom:10px;"><strong>Named Senior Strategist:</strong> Direct communication with experienced specialists—never junior handoffs.</li>
              <li style="margin-bottom:10px;"><strong>Weekly sprint reports &amp; bi-weekly video calls:</strong> Full accountability tied to SQLs and revenue.</li>
              <li style="margin-bottom:10px;"><strong>100% Account Ownership:</strong> You own every ad account, analytics property, audience list, and creative file.</li>
              <li style="margin-bottom:10px;"><strong>Flexible 30-day exit terms:</strong> No 12-month lock-in traps—we earn your renewal every month.</li>
            </ul>

            <h2 class="cs-font_36 mb-4 mt-5 cs-white_color">Frequently Asked Questions</h2>
            <div style="margin-top:24px;">
              <h3 class="cs-font_22 mb-2 cs-white_color">Why do prices adjust by country?</h3>
              <p>Market competition, bilingual Arabic/English requirements, and local operating economics differ sharply between Rawalpindi/Lahore, Dubai/Riyadh, London, and New York. Localized pricing ensures fair local PKR access in Pakistan while delivering 40–60% savings for international and GCC brands.</p>

              <h3 class="cs-font_22 mb-2 cs-white_color">Which currencies and payment channels do you accept?</h3>
              <p>We accept USD, AED, SAR, QAR, KWD, OMR, BHD, GBP, CAD, EUR, AUD, and PKR via Wise Business, direct SWIFT wire, Stripe corporate invoicing, or local Pakistani bank transfer (IBFT).</p>

              <h3 class="cs-font_22 mb-2 cs-white_color">Who owns our ad accounts and tracking data?</h3>
              <p>You retain 100% ownership of your Meta Business Manager, Google Ads accounts, Google Analytics properties, and Tag Manager containers. We operate strictly as partner managers with zero media spend markup.</p>
            </div>

            <div style="margin-top:55px;padding:30px;background:#151515;border-radius:12px;border:1px solid #262626;text-align:center;">
              <h3 class="cs-font_28 cs-white_color" style="margin-top:0;margin-bottom:12px;">Get a Tailored Growth Plan for Your Market</h3>
              <p style="max-width:620px;margin:0 auto 20px;color:#aaa;">
                Try our <a href="../tools/marketing-budget-calculator/" style="color:#e6ad02;">Free Budget Calculator</a> or request a custom 90-day acquisition proposal within 24 hours.
              </p>
              <a href="../contact/" class="cs-btn cs-style1" style="background:#e6ad02;color:#111;font-weight:700;padding:12px 30px;border-radius:6px;text-decoration:none;display:inline-block;margin-right:12px;">Book Discovery Call</a>
              <a href="../quote/" class="cs-btn cs-style1" style="background:transparent;border:1px solid #444;color:#fff;padding:12px 30px;border-radius:6px;text-decoration:none;display:inline-block;">Request Scoped Quote</a>
            </div>

          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- 12-Market Localized Country & Currency Engine -->
  <script>
  (function() {
    var SERVER_COUNTRY = <?php echo json_encode($am_server_country); ?>;
    var MARKETS = {
      US: { name: 'United States', currency: 'USD', sym: '$', note: 'Zero ad-spend markup · 100% ad account ownership · Wise Business & Stripe USD invoicing.', seo: 800, gads: 600, mads: 600, smm: 500, full: 2000, ecom: 2500 },
      AE: { name: 'United Arab Emirates', currency: 'AED', sym: 'AED ', note: '1-hour overlap with Dubai & Abu Dhabi · Bilingual EN/AR SEO & WhatsApp funnels · AED billing.', seo: 2950, gads: 2200, mads: 2200, smm: 1850, full: 7350, ecom: 9200 },
      SA: { name: 'Saudi Arabia', currency: 'SAR', sym: 'SAR ', note: '2-hour overlap with Riyadh & Jeddah · Arabic-first KSA search & LinkedIn B2B · SAR billing.', seo: 3000, gads: 2250, mads: 2250, smm: 1900, full: 7500, ecom: 9400 },
      QA: { name: 'Qatar', currency: 'QAR', sym: 'QAR ', note: '2-hour overlap with Doha · Precision EN/AR Google Search & LinkedIn B2B · QAR billing.', seo: 2900, gads: 2200, mads: 2200, smm: 1820, full: 7300, ecom: 9100 },
      KW: { name: 'Kuwait', currency: 'KWD', sym: 'KWD ', note: '2-hour overlap with Kuwait City · High-intent paid social, Google Ads & SEO · KWD billing.', seo: 245, gads: 185, mads: 185, smm: 155, full: 615, ecom: 770 },
      OM: { name: 'Oman', currency: 'OMR', sym: 'OMR ', note: '1-hour overlap with Muscat · Bilingual search & lead-generation retainers · OMR billing.', seo: 310, gads: 230, mads: 230, smm: 195, full: 770, ecom: 960 },
      BH: { name: 'Bahrain', currency: 'BHD', sym: 'BHD ', note: '2-hour overlap with Manama · GCC B2B, FinTech & hospitality demand gen · BHD billing.', seo: 300, gads: 225, mads: 225, smm: 190, full: 755, ecom: 945 },
      GB: { name: 'United Kingdom', currency: 'GBP', sym: '£', note: 'Shared UK business hours · 40–60% below London agencies · GBP Wise/SWIFT billing.', seo: 650, gads: 490, mads: 490, smm: 410, full: 1600, ecom: 1990 },
      CA: { name: 'Canada', currency: 'CAD', sym: 'CA$', note: 'North America workday overlap · Full-funnel SEO, Google & Meta Ads · CAD invoicing.', seo: 1100, gads: 820, mads: 820, smm: 680, full: 2750, ecom: 3400 },
      EU: { name: 'Europe', currency: 'EUR', sym: '€', note: 'EU workday overlap · GDPR-safe analytics, SEO & paid acquisition · EUR SEPA/Wise billing.', seo: 750, gads: 560, mads: 560, smm: 465, full: 1850, ecom: 2320 },
      AU: { name: 'Australia', currency: 'AUD', sym: 'A$', note: 'APAC-aligned reporting & calls · High-ROAS Search, Meta & SEO · AUD billing.', seo: 1220, gads: 920, mads: 920, smm: 760, full: 3050, ecom: 3800 },
      PK: { name: 'Pakistan', currency: 'PKR', sym: 'PKR ', note: 'Localized Pakistan SME & brand pricing · Zero ad-spend markup · Local bank transfer (IBFT).', seo: 75000, gads: 55000, mads: 55000, smm: 50000, full: 185000, ecom: 240000 }
    };

    function detectCountry() {
      try {
        var qp = new URLSearchParams(window.location.search).get('country');
        if (qp && MARKETS[qp.toUpperCase()]) return qp.toUpperCase();
      } catch(e) {}
      if (SERVER_COUNTRY && MARKETS[SERVER_COUNTRY]) return SERVER_COUNTRY;
      try {
        var saved = localStorage.getItem('am_pricing_country');
        if (saved && MARKETS[saved]) return saved;
      } catch(e) {}
      try {
        var tz = (Intl && Intl.DateTimeFormat) ? Intl.DateTimeFormat().resolvedOptions().timeZone : '';
        if (/Karachi/i.test(tz)) return 'PK';
        if (/Dubai|Abu_Dhabi|Asia\/Dubai/i.test(tz)) return 'AE';
        if (/Riyadh/i.test(tz)) return 'SA';
        if (/Qatar|Doha/i.test(tz)) return 'QA';
        if (/Kuwait/i.test(tz)) return 'KW';
        if (/Muscat/i.test(tz)) return 'OM';
        if (/Bahrain/i.test(tz)) return 'BH';
        if (/London/i.test(tz)) return 'GB';
        if (/Toronto|Vancouver|Montreal|Edmonton|Halifax|Winnipeg/i.test(tz)) return 'CA';
        if (/Australia\//i.test(tz)) return 'AU';
        if (/^Europe\//i.test(tz)) return 'EU';
      } catch(e) {}
      return 'US';
    }

    function applyMarket(code, isManual) {
      var m = MARKETS[code] || MARKETS.US;
      var badge = document.getElementById('am-market-badge');
      var note = document.getElementById('am-market-note');
      var sel = document.getElementById('am-country-select');
      if (badge) badge.textContent = (isManual ? 'Selected Market: ' : 'Showing Pricing For: ') + m.name + ' (' + m.currency + ')';
      if (note) note.textContent = m.note;
      if (sel) sel.value = code;

      document.querySelectorAll('.curr-btn').forEach(function(btn) {
        btn.classList.toggle('active', btn.getAttribute('data-country') === code);
      });
      document.querySelectorAll('.price-amount[data-tier]').forEach(function(el) {
        var t = el.getAttribute('data-tier');
        if (m[t] !== undefined) {
          el.textContent = m.sym + m[t].toLocaleString('en-US');
        }
      });
      document.querySelectorAll('.am-card-cta[data-base-href]').forEach(function(a) {
        a.setAttribute('href', a.getAttribute('data-base-href') + '&country=' + code + '&currency=' + m.currency);
      });
      if (isManual) {
        try { localStorage.setItem('am_pricing_country', code); } catch(e) {}
        if (typeof gtag === 'function') {
          gtag('event', 'pricing_toggle_used', { country: code, currency: m.currency, page_location: window.location.href });
        }
      }
    }

    var initial = detectCountry();
    applyMarket(initial, false);
    document.querySelectorAll('.curr-btn').forEach(function(btn) {
      btn.addEventListener('click', function() { applyMarket(this.getAttribute('data-country'), true); });
    });
    var sel = document.getElementById('am-country-select');
    if (sel) sel.addEventListener('change', function() { applyMarket(this.value, true); });
  })();
  </script>

  <?php include_once('../include/footer1.php'); ?>
  <script src="../assets/js/plugins/jquery-3.6.0.min.js"></script>
  <script src="../assets/js/main.js?v=20260820-aurora1"></script>
</body>
</html>
