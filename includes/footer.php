<?php require_once __DIR__ . '/form-guard.php'; ?>
<!-- Footer -->
<footer class="relative bg-secondary-dark text-white">
  <!-- Top Divider / Glow Line -->
  <div class="absolute top-0 left-0 right-0">
    <div class="h-px bg-gradient-to-r from-transparent via-primary/80 to-transparent"></div>
    <div class="h-px bg-gradient-to-r from-transparent via-primary/50 to-transparent mt-px"></div>
    <div class="h-px bg-gradient-to-r from-transparent via-primary/30 to-transparent mt-px"></div>
    <div class="h-6 bg-gradient-to-b from-primary/8 to-transparent"></div>
  </div>
  <!-- Main Footer -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

      <!-- About Column -->
      <div class="lg:col-span-1">
        <a href="index.php" class="inline-block mb-6">
          <img src="images/logo.png" alt="Akani BEE Ratings" width="176" height="71" loading="lazy" decoding="async" class="h-12 w-auto brightness-0 invert opacity-90">
        </a>
        <h3 class="text-lg font-semibold mb-3">What is Akani?</h3>
        <p class="text-sm text-gray-400 leading-relaxed mb-6">AKANI is a Tsonga word meaning "Building together." Our mission follows the same philosophy: "Together WE Build."</p>
        <div class="flex items-center gap-3">
          <a href="https://www.linkedin.com/company/akani-bee-ratings/" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center hover:bg-primary transition-colors" aria-label="LinkedIn">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h3 class="text-lg font-semibold mb-5">Quick Links</h3>
        <ul class="space-y-3">
          <li><a href="company-overview.php" class="text-sm text-gray-400 hover:text-primary transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5"></i> Company Overview</a></li>
          <li><a href="what-we-offer.php" class="text-sm text-gray-400 hover:text-primary transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5"></i> What We Offer</a></li>
          <li><a href="our-process.php" class="text-sm text-gray-400 hover:text-primary transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5"></i> Our Process</a></li>
          <li><a href="bee-codes.php" class="text-sm text-gray-400 hover:text-primary transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5"></i> B-BBEE Codes</a></li>
          <li><a href="faqs.php" class="text-sm text-gray-400 hover:text-primary transition-colors flex items-center gap-2"><i data-lucide="chevron-right" class="w-3.5 h-3.5"></i> FAQs</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div>
        <h3 class="text-lg font-semibold mb-5">Contact Us</h3>
        <ul class="space-y-4">
          <li class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0 mt-0.5">
              <i data-lucide="map-pin" class="w-4 h-4 text-primary"></i>
            </div>
            <div class="text-sm text-gray-400 leading-relaxed">Suite 002, Ground Floor, Block A<br>11 Naivasha Street<br>Sunninghill, Sandton 2191</div>
          </li>
          <li class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
              <i data-lucide="phone" class="w-4 h-4 text-primary"></i>
            </div>
            <div>
              <a href="tel:+27834591583" class="text-sm text-gray-400 hover:text-primary transition-colors block">+27 83 459 1583</a>
              <a href="https://wa.me/27786204360" target="_blank" rel="noopener" class="text-sm text-gray-400 hover:text-green-400 transition-colors flex items-center gap-1.5 mt-1">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                +27 78 620 4360
              </a>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0">
              <i data-lucide="mail" class="w-4 h-4 text-primary"></i>
            </div>
            <a href="mailto:info@akanibee.co.za" class="text-sm text-gray-400 hover:text-primary transition-colors">info@akanibee.co.za</a>
          </li>
        </ul>
      </div>

      <!-- Newsletter - CossUI Form -->
      <div>
        <h3 class="text-lg font-semibold mb-5">Get a Free Gap Analysis</h3>
        <p class="text-sm text-gray-400 mb-5">Drop your email and we'll send you a free B-BBEE gap analysis overview for your business.</p>
        <form method="post" action="contact-me.php">
          <div class="coss-field">
            <div class="coss-input-wrapper coss-input-wrapper--dark" style="padding-right: 2.75rem;">
              <input type="email" name="email" placeholder="Your email address" required
                class="coss-input coss-input--dark">
              <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 p-2 bg-primary rounded-md hover:bg-primary-hover transition-colors" aria-label="Submit email">
                <i data-lucide="send" class="w-4 h-4 text-white"></i>
              </button>
            </div>
            <p class="coss-field-description text-gray-500">No spam. We'll reach out with your free report.</p>
          </div>
          <!-- Bot protection -->
          <?php form_guard_honeypot(); ?>
          <?php turnstile_widget('dark'); ?>
        </form>
      </div>

    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="border-t border-white/10">
    <!-- pb-24 keeps the credit line clear of the floating WhatsApp / scroll-top buttons -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-24">
      <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-center sm:text-left">
          <p class="text-sm text-gray-500">&copy; <?= date('Y') ?> Akani BEE Ratings. All rights reserved.</p>
          <p class="text-sm text-gray-300 mt-2 flex flex-wrap items-center justify-center sm:justify-start gap-x-1.5 gap-y-1">
            <i data-lucide="code-2" class="w-4 h-4 text-primary"></i>
            <span class="whitespace-nowrap">Designed &amp; built by</span>
            <a href="https://www.bantucreativesolutions.co.za/" target="_blank" rel="noopener" class="font-semibold text-primary hover:text-primary-light transition-colors">Bantu Creative Solutions</a>
          </p>
        </div>
        <div class="flex items-center gap-6">
          <a href="popia-statement.php" class="text-xs text-gray-500 hover:text-primary transition-colors">Privacy Policy</a>
          <a href="impartiality-statement.php" class="text-xs text-gray-500 hover:text-primary transition-colors">Impartiality</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/27786204360" target="_blank" rel="noopener"
  class="fixed bottom-6 left-6 w-14 h-14 bg-green-500 text-white rounded-full shadow-lg hover:bg-green-600 transition-all duration-300 z-50 flex items-center justify-center hover:scale-110"
  aria-label="Chat on WhatsApp">
  <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>

<!-- Scroll to Top Button -->
<button onclick="window.scrollTo({top:0,behavior:'smooth'})" id="scrollTopBtn"
  class="fixed bottom-6 right-6 w-11 h-11 bg-primary text-white rounded-xl shadow-lg hover:bg-primary-hover transition-all duration-300 opacity-0 invisible z-50 flex items-center justify-center hover:scale-105"
  aria-label="Scroll to top">
  <i data-lucide="arrow-up" class="w-5 h-5"></i>
</button>

<script>
// Initialize Lucide icons (script is deferred, so wait for DOMContentLoaded)
document.addEventListener('DOMContentLoaded', () => lucide.createIcons());

// Cloudflare Turnstile, loaded on demand.
//
// The widget is in the footer, so it appears on every page. Fetching the
// challenge platform eagerly made it by far the heaviest thing on pages where
// nobody submits anything, and it competed for bandwidth with the hero image,
// Alpine and the icon library.
//
// It is fetched on the first sign of a real visitor - a pointer, a key, a
// scroll - or once the page has gone idle, whichever comes first. That is well
// before anyone can fill in a form, so a token is always ready at submit time,
// and the server verifies every submission regardless.
(function () {
  const holders = document.querySelectorAll('.cf-turnstile');
  if (!holders.length) return;

  let started = false;
  const events = ['pointerdown', 'keydown', 'scroll', 'touchstart'];

  function load() {
    if (started) return;
    started = true;
    events.forEach((e) => window.removeEventListener(e, load));

    window.onloadTurnstileCallback = function () {
      holders.forEach((el) => {
        if (el.dataset.rendered) return;
        el.dataset.rendered = '1';
        window.turnstile.render(el, {
          sitekey: el.dataset.sitekey,
          theme: el.dataset.theme,
          size: el.dataset.size,
          'refresh-expired': 'auto'
        });
      });
    };

    const s = document.createElement('script');
    s.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=onloadTurnstileCallback';
    s.async = true;
    s.defer = true;
    document.head.appendChild(s);
  }

  events.forEach((e) => window.addEventListener(e, load, { once: true, passive: true }));

  // Fallback for a visitor who reads without touching anything.
  window.addEventListener('load', function () {
    if ('requestIdleCallback' in window) {
      requestIdleCallback(load, { timeout: 4000 });
    } else {
      setTimeout(load, 2500);
    }
  });

  // A form submitted before the widget has produced a token would be rejected
  // server-side, so hold the submit until it has one.
  document.querySelectorAll('form').forEach((form) => {
    if (!form.querySelector('.cf-turnstile')) return;
    form.addEventListener('submit', function (ev) {
      const field = form.querySelector('[name="cf-turnstile-response"]');
      if (!field || !field.value) {
        ev.preventDefault();
        load();
        const btn = form.querySelector('[type="submit"]');
        if (btn) btn.disabled = true;
        const waitFor = setInterval(function () {
          const f = form.querySelector('[name="cf-turnstile-response"]');
          if (f && f.value) {
            clearInterval(waitFor);
            if (btn) btn.disabled = false;
            form.submit();
          }
        }, 250);
        setTimeout(function () {
          clearInterval(waitFor);
          if (btn) btn.disabled = false;
        }, 15000);
      }
    });
  });
})();

// Turnstile tokens are single-use. A page that comes back after a rejected
// submit still holds the spent token - from the back/forward cache, or simply
// restored by the browser on a plain Back. The submit handler above only steps
// in when the token field is empty, so a stale value would sail straight
// through and be rejected again, identically, for as long as the visitor keeps
// trying. Reset whenever a widget is still carrying a token, not just on a
// bfcache restore.
window.addEventListener('pageshow', (event) => {
  if (!window.turnstile) return;
  document.querySelectorAll('.cf-turnstile').forEach((el) => {
    const field = el.querySelector('[name="cf-turnstile-response"]');
    if (event.persisted || (field && field.value)) {
      window.turnstile.reset(el);
    }
  });
});

// Scroll to top button visibility
const scrollBtn = document.getElementById('scrollTopBtn');
window.addEventListener('scroll', () => {
  if (window.scrollY > 400) {
    scrollBtn.classList.remove('opacity-0', 'invisible');
    scrollBtn.classList.add('opacity-100', 'visible');
  } else {
    scrollBtn.classList.add('opacity-0', 'invisible');
    scrollBtn.classList.remove('opacity-100', 'visible');
  }
});
</script>
