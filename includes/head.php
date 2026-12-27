<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="author" content="Akani BEE Ratings (Pty) Ltd">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="geo.region" content="ZA-GT">
<meta name="geo.placename" content="Sandton, Johannesburg">
<meta name="geo.position" content="-26.030685;28.065414">
<meta name="ICBM" content="-26.030685, 28.065414">
<?php
  require_once __DIR__ . '/form-guard.php';
  $canonical_path = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
  $canonical_suffix = ($canonical_path === 'index.php') ? '' : $canonical_path;
?>
<link rel="canonical" href="https://akanibee.co.za/<?= htmlspecialchars($canonical_suffix, ENT_QUOTES, 'UTF-8') ?>">
<link rel="preconnect" href="https://unpkg.com" crossorigin>
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="dns-prefetch" href="https://unpkg.com">
<link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
<link rel="icon" href="favicon.ico" type="image/x-icon">
<link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
<link rel="manifest" href="site.webmanifest">
<!-- Open Graph -->
<meta property="og:site_name" content="Akani BEE Ratings">
<meta property="og:locale" content="en_ZA">
<meta property="og:type" content="website">
<meta property="og:image" content="https://akanibee.co.za/images/og-card.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Akani BEE Ratings - SANAS-accredited B-BBEE verification agency">
<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="https://akanibee.co.za/images/og-card.png">
<!-- Organization Schema (site-wide) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["Organization", "LocalBusiness"],
  "@id": "https://akanibee.co.za/#organization",
  "name": "Akani BEE Ratings (Pty) Ltd",
  "alternateName": ["Akani BEE Ratings", "Akani", "Akani BEE", "AkaniBEE"],
  "url": "https://akanibee.co.za",
  "logo": "https://akanibee.co.za/logo.png",
  "image": "https://akanibee.co.za/images/og-card.png",
  "description": "SANAS-accredited B-BBEE verification agency in Sandton, Johannesburg providing BEE certificates, compliance services, evidence collation, gap analysis, and BEE training across South Africa.",
  "telephone": ["+27834591583", "+27786204360"],
  "email": "info@akanibee.co.za",
  "foundingDate": "2020",
  "areaServed": {
    "@type": "Country",
    "name": "South Africa"
  },
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Suite 002, Ground Floor, Block A, 11 Naivasha Rd",
    "addressLocality": "Sunninghill",
    "addressRegion": "Gauteng",
    "postalCode": "2157",
    "addressCountry": "ZA"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": -26.030685,
    "longitude": 28.065414
  },
  "sameAs": [
    "https://www.linkedin.com/company/akani-bee-ratings"
  ],
  "priceRange": "$$",
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"],
    "opens": "08:00",
    "closes": "17:00"
  },
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "B-BBEE Services",
    "itemListElement": [
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "B-BBEE Verification",
          "description": "Comprehensive B-BBEE verification and certification services for EME, QSE, and large enterprises."
        }
      },
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "Evidence Collation",
          "description": "Expert guidance in compiling and organising B-BBEE scorecard evidence for verification audits."
        }
      },
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "BEE Gap Analysis",
          "description": "Strategic gap analysis to identify improvement areas for your B-BBEE scorecard."
        }
      },
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "BEE Training and Insights",
          "description": "Training sessions and insights to help businesses understand B-BBEE codes and compliance."
        }
      }
    ]
  }
}
</script>
<!-- WebSite Schema (brand-name signal for search engines) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "@id": "https://akanibee.co.za/#website",
  "url": "https://akanibee.co.za/",
  "name": "Akani BEE Ratings",
  "alternateName": ["Akani", "AkaniBEE", "Akani BEE"],
  "publisher": { "@id": "https://akanibee.co.za/#organization" },
  "inLanguage": "en-ZA"
}
</script>
<!-- Tailwind CSS (prebuilt — regenerate with: npx tailwindcss@3.4.17 -c tailwind.config.js -i tailwind.input.css -o css/tailwind.css --minify) -->
<link rel="stylesheet" href="css/tailwind.css">
<!-- Google Fonts - Inter -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<!-- Loaded asynchronously: as a normal stylesheet this blocked first paint for
     ~1.4s on a throttled mobile connection, which was the largest single cost
     in both FCP and LCP once the hero image stopped waiting on JavaScript.
     The face already uses display=swap, so text paints in the fallback first
     either way. -->
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"></noscript>
<!-- Lucide Icons CDN (deferred; icons initialised on DOMContentLoaded in footer.php) -->
<script defer src="https://unpkg.com/lucide@0.525.0/dist/umd/lucide.min.js"></script>
<?php if (turnstile_enabled()): ?>
<!-- Cloudflare Turnstile. Loaded lazily from footer.php rather than here: the
     widget sits in the footer newsletter form, so it is present on every page,
     and fetching it eagerly put the whole challenge platform in the critical
     path of pages nobody submits a form on. -->
<link rel="dns-prefetch" href="https://challenges.cloudflare.com">
<?php endif; ?>
<style>
  * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
  [x-cloak] { display: none !important; }
  .glass { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
  html { scroll-behavior: smooth; }


  /* === CossUI Form Component Styles === */

  /* CossUI Field wrapper */
  .coss-field {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 0.5rem;
  }

  /* CossUI Label */
  .coss-label {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
    font-size: 0.875rem;
    line-height: 1rem;
    color: var(--tw-foreground, #0a0a0a);
  }
  .coss-label--light {
    color: #d1d5db;
  }

  /* CossUI Input wrapper - replicates the border/ring/shadow pattern */
  .coss-input-wrapper {
    position: relative;
    display: inline-flex;
    width: 100%;
    border-radius: 0.5rem;
    border: 1px solid #e5e5e5;
    background-color: #ffffff;
    color: #0a0a0a;
    box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.03);
    transition: box-shadow 0.15s ease, border-color 0.15s ease;
  }
  .coss-input-wrapper:focus-within {
    border-color: #ce9b01;
    box-shadow: 0 0 0 3px rgba(206, 155, 1, 0.15);
  }
  .coss-input-wrapper:has([aria-invalid="true"]) {
    border-color: rgba(239, 68, 68, 0.36);
  }
  .coss-input-wrapper:has([aria-invalid="true"]):focus-within {
    border-color: rgba(239, 68, 68, 0.64);
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
  }
  .coss-input-wrapper:has(:disabled) {
    opacity: 0.64;
  }

  /* Dark variant (for use on dark backgrounds) */
  .coss-input-wrapper--dark {
    border-color: rgba(255, 255, 255, 0.1);
    background-color: rgba(255, 255, 255, 0.08);
    color: #ffffff;
  }
  .coss-input-wrapper--dark:focus-within {
    border-color: #ce9b01;
    box-shadow: 0 0 0 3px rgba(206, 155, 1, 0.2);
  }

  /* CossUI Input element */
  .coss-input {
    height: 2.25rem;
    width: 100%;
    min-width: 0;
    border-radius: inherit;
    padding-left: calc(0.75rem - 1px);
    padding-right: calc(0.75rem - 1px);
    line-height: 2.25rem;
    outline: none;
    background: transparent;
    font-size: 0.875rem;
  }
  .coss-input::placeholder {
    color: rgba(115, 115, 115, 0.72);
  }
  .coss-input--dark::placeholder {
    color: rgba(156, 163, 175, 0.5);
  }
  .coss-input--sm {
    height: 1.875rem;
    padding-left: calc(0.625rem - 1px);
    padding-right: calc(0.625rem - 1px);
    line-height: 1.875rem;
  }
  .coss-input--lg {
    height: 2.5rem;
    line-height: 2.5rem;
  }

  /* CossUI Textarea */
  .coss-textarea {
    width: 100%;
    min-height: 5rem;
    border-radius: inherit;
    padding: calc(0.375rem - 1px) calc(0.75rem - 1px);
    outline: none;
    background: transparent;
    font-size: 0.875rem;
    resize: vertical;
    field-sizing: content;
  }
  .coss-textarea::placeholder {
    color: rgba(115, 115, 115, 0.72);
  }
  .coss-textarea--dark {
    color: #ffffff;
  }
  .coss-textarea--dark::placeholder {
    color: rgba(156, 163, 175, 0.5);
  }

  /* CossUI Select */
  .coss-select {
    height: 2.25rem;
    width: 100%;
    min-width: 0;
    border-radius: inherit;
    padding-left: calc(0.75rem - 1px);
    padding-right: 2rem;
    line-height: 2.25rem;
    outline: none;
    background: transparent;
    font-size: 0.875rem;
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23737373' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.25rem 1.25rem;
  }
  .coss-select--dark {
    color: #d1d5db;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%239ca3af' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
  }
  .coss-select option {
    color: #0a0a0a;
    background: #ffffff;
  }

  /* CossUI Button */
  .coss-btn {
    position: relative;
    display: inline-flex;
    flex-shrink: 0;
    cursor: pointer;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    white-space: nowrap;
    border-radius: 0.5rem;
    border: 1px solid transparent;
    font-weight: 500;
    font-size: 0.875rem;
    outline: none;
    transition: box-shadow 0.15s ease, background-color 0.15s ease, transform 0.1s ease;
  }
  .coss-btn:focus-visible {
    box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px #ce9b01;
  }
  .coss-btn:disabled {
    pointer-events: none;
    opacity: 0.64;
  }
  .coss-btn svg {
    width: 1rem;
    height: 1rem;
    flex-shrink: 0;
    pointer-events: none;
    opacity: 0.8;
  }

  /* CossUI Button - Default (Primary) variant */
  .coss-btn--default {
    height: 2.25rem;
    padding: 0 calc(0.75rem - 1px);
    border-color: #ce9b01;
    background-color: #ce9b01;
    color: #ffffff;
    box-shadow: 0 1px 2px 0 rgba(206, 155, 1, 0.24), inset 0 1px 0 0 rgba(255, 255, 255, 0.16);
  }
  .coss-btn--default:hover {
    background-color: rgba(206, 155, 1, 0.9);
  }
  .coss-btn--default:active {
    background-color: rgba(206, 155, 1, 0.9);
    box-shadow: inset 0 1px 0 0 rgba(0, 0, 0, 0.08);
  }

  /* CossUI Button - Large */
  .coss-btn--lg {
    height: 2.5rem;
    padding: 0 calc(0.875rem - 1px);
    font-size: 1rem;
  }

  /* CossUI Button - Outline variant */
  .coss-btn--outline {
    height: 2.25rem;
    padding: 0 calc(0.75rem - 1px);
    border-color: #e5e5e5;
    background-color: #ffffff;
    color: #0a0a0a;
    box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.03);
  }
  .coss-btn--outline:hover {
    background-color: rgba(245, 245, 245, 0.5);
  }

  /* CossUI Button - Ghost variant */
  .coss-btn--ghost {
    height: 2.25rem;
    padding: 0 calc(0.75rem - 1px);
    border-color: transparent;
    background-color: transparent;
    color: #0a0a0a;
  }
  .coss-btn--ghost:hover {
    background-color: rgba(245, 245, 245, 0.5);
  }

  /* CossUI Field Description */
  .coss-field-description {
    font-size: 0.75rem;
    color: #737373;
  }

  /* CossUI Field Error */
  .coss-field-error {
    font-size: 0.75rem;
    color: #b91c1c;
  }

  /* CossUI Marquee — continuously scrolling logo strip.
     The track holds two identical sets, so translating it by exactly -50%
     lands the second set where the first began and the loop is seamless. */
  .coss-marquee {
    width: 100%;
    overflow: hidden;
    -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
            mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
  }
  .coss-marquee__track {
    display: flex;
    width: max-content;
    animation: coss-marquee var(--coss-marquee-duration, 28s) linear infinite;
  }
  /* Only keyboard focus pauses the scroll. Pausing on hover meant the strip
     froze the moment anyone pointed at it, which reads as broken. */
  .coss-marquee:focus-within .coss-marquee__track {
    animation-play-state: paused;
  }
  .coss-marquee__set {
    display: flex;
    align-items: center;
    gap: 3.5rem;
    margin: 0;
    /* vertical padding leaves room for the hover lift, which the strip's
       overflow:hidden would otherwise clip */
    padding: 0.75rem 1.75rem;
    list-style: none;
  }
  .coss-marquee__item {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  /* Some brands publish only a white-on-transparent logo, drawn for their own
     dark header. Rather than recolour the mark, it gets the dark ground it
     was designed for. */
  .coss-marquee__item--dark {
    background: #1a1a2e;
    border-radius: 0.5rem;
    padding: 0.7rem 1.15rem;
  }
  .coss-marquee__item img {
    height: 3rem;
    width: auto;
    max-width: 11rem;
    object-fit: contain;
    /* logos show in their own colours; hovering lifts the one under the
       cursor rather than colouring it in */
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                filter 0.35s ease;
  }
  .coss-marquee__item:hover img,
  .coss-marquee__item a:focus-visible img {
    transform: translateY(-5px) scale(1.1);
    filter: drop-shadow(0 8px 14px rgba(0, 0, 0, 0.16));
  }
  /* on a chip, move the chip itself so the logo does not grow past its edge */
  .coss-marquee__item--dark { transition: transform 0.35s cubic-bezier(0.22,1,0.36,1), box-shadow 0.35s ease; }
  .coss-marquee__item--dark:hover,
  .coss-marquee__item--dark:focus-within {
    transform: translateY(-5px) scale(1.06);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.22);
  }
  .coss-marquee__item--dark:hover img,
  .coss-marquee__item--dark a:focus-visible img { transform: none; filter: none; }
  /* Fallback for a client with no logo file yet — the name set as a wordmark,
     weighted to sit at roughly the same visual size as the logos beside it. */
  .coss-marquee__wordmark {
    display: block;
    white-space: nowrap;
    font-size: 1.125rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #1a1a2e;
    transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), color 0.35s ease;
  }
  .coss-marquee__item:hover .coss-marquee__wordmark,
  .coss-marquee__item a:focus-visible .coss-marquee__wordmark {
    transform: translateY(-5px) scale(1.1);
    color: #c8941f;
  }

  @keyframes coss-marquee {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
  }
  /* Anyone who has asked for less motion gets a static, scrollable strip. */
  @media (prefers-reduced-motion: reduce) {
    .coss-marquee { overflow-x: auto; }
    .coss-marquee__track { animation: none; }
    .coss-marquee__set:nth-child(2) { display: none; }
    .coss-marquee__item img,
    .coss-marquee__wordmark { transition: none; }
    .coss-marquee__item:hover img,
    .coss-marquee__item:hover .coss-marquee__wordmark,
    .coss-marquee__item--dark:hover { transform: none; }
  }
</style>
<!-- Alpine.js for interactivity -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
