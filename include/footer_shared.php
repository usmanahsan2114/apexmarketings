<?php
$am_base = $am_base ?? '';
$am_home = $am_base !== '' ? $am_base : './';
?>
<!-- WhatsApp floating CTA (desktop / tablet) -->
<a href="https://wa.me/923392012739?text=Hi%20Apex%20Marketings%2C%20I%27d%20like%20to%20discuss%20growth%20marketing%20or%20request%20a%20quote."
   target="_blank"
   rel="noopener"
   aria-label="Chat with Apex Marketings on WhatsApp"
   class="apex-wa-btn"
   style="position:fixed;bottom:24px;right:24px;z-index:9999;background:#25D366;color:#fff;width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,0.35);transition:transform 0.2s;">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32" fill="white" aria-hidden="true">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
    </svg>
</a>
<style>
.apex-wa-btn:hover { transform: scale(1.08); }
.apex-wa-btn:focus-visible { outline: 3px solid #25D366; outline-offset: 4px; }
@media (prefers-reduced-motion: reduce) {
  .apex-wa-btn { transition: none; }
}
.mobile-sticky-ctas {
  display: none;
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  background: #11161f;
  border-top: 1px solid rgba(255,255,255,0.12);
  box-shadow: 0 -4px 18px rgba(0,0,0,0.35);
  z-index: 9998;
}
.mobile-sticky-ctas .m-cta {
  flex: 1;
  text-align: center;
  padding: 13px 8px;
  font-size: 14px;
  font-weight: 700;
  text-decoration: none;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
}
.m-cta-call {
  background: #141b26;
  color: #ffffff;
  border-right: 1px solid rgba(255,255,255,0.12);
}
.m-cta-wa {
  background: #15803d;
  color: #ffffff;
}
.m-cta-quote {
  background: #e6ad02;
  color: #111111 !important;
}
@media (max-width: 768px) {
  .mobile-sticky-ctas {
    display: flex;
  }
  .apex-wa-btn {
    display: none !important;
  }
}
</style>

<!-- Mobile Sticky CTAs (unified across all pages) -->
<div class="mobile-sticky-ctas" role="region" aria-label="Quick contact actions">
  <a href="tel:+923392012739" class="m-cta m-cta-call">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 00-1.01.24l-1.57 1.97c-2.83-1.35-5.48-3.9-6.89-6.83l1.95-1.66c.27-.28.35-.67.24-1.02-.37-1.11-.56-2.3-.56-3.53 0-.54-.45-.99-.99-.99H4.19C3.65 3 3 3.24 3 3.99 3 13.28 10.73 21 20.01 21c.71 0 .99-.63.99-1.18v-3.45c0-.54-.45-.99-.99-.99z"/></svg>
    Call
  </a>
  <a href="https://wa.me/923392012739?text=Hi%20Apex%20Marketings%2C%20I%27d%20like%20a%20marketing%20quote." target="_blank" rel="noopener" class="m-cta m-cta-wa">
    WhatsApp
  </a>
  <a href="<?php echo $am_base; ?>quote/" class="m-cta m-cta-quote">
    Free Quote
  </a>
</div>

<footer class="cs-fooer">
  <div class="cs-fooer_main" style="background-image: url('<?php echo $am_base; ?>assets/img/footer/back.webp'); background-size: cover; background-position: center; background-repeat: no-repeat; padding: 50px 0; color: #fff;">
    <div class="container">
      <!-- APEX_FOOTER_HUBS -->
      <div class="row">
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <p class="cs-widget_title">Services</p>
            <ul class="cs-menu_widget cs-mp0">
              <li><a href="<?php echo $am_base; ?>services/seo-services/">SEO Services</a></li>
              <li><a href="<?php echo $am_base; ?>services/google-ads-management/">Google Ads Management</a></li>
              <li><a href="<?php echo $am_base; ?>services/meta-ads-management/">Meta Ads Management</a></li>
              <li><a href="<?php echo $am_base; ?>services/social-media-management/">Social Media Management</a></li>
              <li><a href="<?php echo $am_base; ?>services/lead-generation/">Lead Generation</a></li>
              <li><a href="<?php echo $am_base; ?>services/ai-seo-aeo-geo/">AI SEO, AEO &amp; GEO</a></li>
              <li><a href="<?php echo $am_base; ?>services/ai-marketing-automation/">AI WhatsApp &amp; CRM Automation</a></li>
              <li><a href="<?php echo $am_base; ?>services/ai-paid-media-optimization/">AI Paid Media Optimization</a></li>
              <li><a href="<?php echo $am_base; ?>services/ai-content-programmatic-seo/">AI Content &amp; Programmatic SEO</a></li>
              <li><a href="<?php echo $am_base; ?>services/">View all services</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <p class="cs-widget_title">GCC &amp; Global Markets</p>
            <ul class="cs-menu_widget cs-mp0">
              <li><a href="<?php echo $am_base; ?>locations/uae/">UAE (Dubai &amp; Abu Dhabi)</a></li>
              <li><a href="<?php echo $am_base; ?>locations/saudi-arabia/">Saudi Arabia (Riyadh)</a></li>
              <li><a href="<?php echo $am_base; ?>locations/qatar/">Qatar (Doha)</a></li>
              <li><a href="<?php echo $am_base; ?>locations/gcc/">GCC Growth Hub</a></li>
              <li><a href="<?php echo $am_base; ?>locations/usa/">USA</a></li>
              <li><a href="<?php echo $am_base; ?>locations/uk/">UK</a></li>
              <li><a href="<?php echo $am_base; ?>locations/">All locations</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <p class="cs-widget_title">Industries</p>
            <ul class="cs-menu_widget cs-mp0">
              <li><a href="<?php echo $am_base; ?>industries/ecommerce/">E-Commerce</a></li>
              <li><a href="<?php echo $am_base; ?>industries/b2b-services/">B2B Services</a></li>
              <li><a href="<?php echo $am_base; ?>industries/local-businesses/">Local Businesses</a></li>
              <li><a href="<?php echo $am_base; ?>industries/healthcare/">Healthcare</a></li>
              <li><a href="<?php echo $am_base; ?>industries/">All industries</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <p class="cs-widget_title">Resources &amp; Quotes</p>
            <ul class="cs-menu_widget cs-mp0">
              <li><a href="<?php echo $am_base; ?>quote/">Get a Free Quote</a></li>
              <li><a href="<?php echo $am_base; ?>pricing/">Transparent Pricing</a></li>
              <li><a href="<?php echo $am_base; ?>case-studies/">Case Studies</a></li>
              <li><a href="<?php echo $am_base; ?>tools/marketing-budget-calculator/">Budget Calculator</a></li>
              <li><a href="<?php echo $am_base; ?>blogs/">Growth Blog</a></li>
              <li><a href="<?php echo $am_base; ?>compare/">Comparisons</a></li>
              <li><a href="<?php echo $am_base; ?>resources/">All Resources</a></li>
              <li><a href="<?php echo $am_base; ?>Apex-Marketings-2027-Catalogue.pdf" target="_blank" rel="noopener">2027 Growth Catalogue (PDF)</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="cs-height_50 cs-height_lg_30"></div>
      <!-- /APEX_FOOTER_HUBS -->
      <div class="row">
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <div class="cs-text_widget">
              <a href="<?php echo $am_home; ?>">
                <img src="<?php echo $am_base; ?>assets/img/footer/footer_logo.svg" alt="Apex Marketings Footer Logo" width="120" height="120" decoding="async" loading="lazy">
              </a>
            </div>
            <div class="cs-social_btns cs-style1">
              <a href="https://www.facebook.com/people/Apex-Marketings/100093508323539/" class="cs-center" target="_blank" rel="noopener noreferrer" aria-label="Apex Marketings on Facebook">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24h11.495v-9.294H9.691v-3.622h3.129V8.413c0-3.1 1.894-4.788 4.659-4.788 1.325 0 2.463.099 2.794.143v3.243l-1.918.001c-1.505 0-1.797.715-1.797 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.324V1.325C24 .593 23.407 0 22.675 0z" fill="currentColor" /></svg>
              </a>
              <a href="https://www.instagram.com/apexmarketings/" class="cs-center" target="_blank" rel="noopener noreferrer" aria-label="Apex Marketings on Instagram">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 2.163c3.204 0 3.584.012 4.849.07 1.366.062 2.633.34 3.608 1.316.975.975 1.254 2.243 1.316 3.608.058 1.265.07 1.645.07 4.849s-.012 3.584-.07 4.849c-.062 1.366-.34 2.633-1.316 3.608-.975.975-2.243 1.254-3.608 1.316-1.265.058-1.645.07-4.849.07s-3.584-.012-4.849-.07c-1.366-.062-2.633-.34-3.608-1.316-.975-.975-1.254-2.243-1.316-3.608C2.175 15.584 2.163 15.204 2.163 12s.012-3.584.07-4.849c.062-1.366.34-2.633 1.316-3.608.975-.975 2.243-1.254 3.608-1.316 1.265-.058 1.645-.07 4.849-.07zM12 0C8.741 0 8.332.014 7.053.072 5.775.13 4.633.387 3.677 1.343 2.721 2.299 2.463 3.441 2.405 4.719 2.347 5.998 2.333 6.407 2.333 12c0 5.593.014 6.002.072 7.281.058 1.278.316 2.42 1.272 3.376.956.956 2.098 1.214 3.376 1.272 1.279.058 1.688.072 7.281.072 5.593 0 6.002-.014 7.281-.072 1.278-.058 2.42-.316 3.376-1.272.956-.956 1.214-2.098 1.272-3.376.058-1.279.072-1.688.072-7.281 0-5.593-.014-6.002-.072-7.281-.058-1.278-.316-2.42-1.272-3.376-.956-.956-2.098-1.214-3.376-1.272C18.002.014 17.593 0 12 0zm0 5.838c-3.403 0-6.162 2.76-6.162 6.162S8.597 18.162 12 18.162 18.162 15.403 18.162 12 15.403 5.838 12 5.838zm0 10.162c-2.206 0-4-1.794-4-4s1.794-4 4-4 4 1.794 4 4-1.794 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.441 0 .796.645 1.441 1.441 1.441.796 0 1.441-.645 1.441-1.441 0-.796-.645-1.441-1.441-1.441z" fill="currentColor" /></svg>
              </a>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <p class="cs-widget_title">Contact Us</p>
            <ul class="cs-menu_widget cs-mp0">
              <li><a href="tel:+923392012739"><b>+92 339 2012739</b></a></li>
              <li><a href="mailto:info@apexmarketings.com">info@apexmarketings.com</a></li>
              <li><a href="<?php echo $am_base; ?>quote/">Request a Proposal &rarr;</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <p class="cs-widget_title">Where We Work</p>
            <ul class="cs-menu_widget cs-mp0">
              <li>Remote-first team, headquartered in Rawalpindi, Pakistan</li>
              <li>Serving the UAE, Saudi Arabia, Qatar, UK, USA &amp; Canada</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="cs-footer_item">
            <p class="cs-widget_title">Subscribe</p>
            <div class="cs-newsletter cs-style1">
              <form method="post" action="<?php echo $am_base; ?>subscribe/" class="cs-newsletter_form"><input type="text" name="website" autocomplete="off" tabindex="-1" aria-hidden="true" style="position:absolute;left:-9999px;"><?php require_once __DIR__ . '/../private/mail.php'; echo apex_time_field(); ?><input type="hidden" name="source" value="footer">
                <input type="email" name="email" required class="cs-newsletter_input" placeholder="you@company.com" aria-label="Email address for newsletter">
                <button type="submit" class="cs-newsletter_btn" aria-label="Subscribe to newsletter"><span>Send</span></button>
              </form>
              <div class="cs-newsletter_text">Weekly GCC &amp; international performance marketing insights.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="cs-bottom_footer">
      <div class="cs-bottom_footer_left">
        <div class="cs-copyright">Copyright &copy; <?php echo date('Y'); ?> <a href="https://apexmarketings.com/" style="color: #60a5fa;">Apex Marketings</a>.</div>
      </div>
      <div class="cs-bottom_footer_right">
        <ul class="cs-footer_links cs-mp0">
          <li><a href="<?php echo $am_base; ?>payment-and-refund-policy/">Payments Policy</a></li>
          <li><a href="<?php echo $am_base; ?>privacy-policy/">Privacy Policy</a></li>
          <li><a href="/sitemap.html" data-no-swup>Sitemap</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>
