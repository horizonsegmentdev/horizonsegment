<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Professional Website</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="assets/images/logo.png" type="image/png" sizes="32x32">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="apple-touch-icon" href="assets/images/logo.png">
  <link rel="shortcut icon" href="assets/images/logo.png">

  <!-- Google Fonts -->
  <!-- Google Font: Montserrat -->
  <!-- <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet"> -->

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <!-- Font Awesome for Arrow -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/styles.css">
  <!-- Custom CSS -->
   <!-- Mobile & viewport -->
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Charset -->
<meta charset="utf-8">

<!-- Open Graph (Facebook / LinkedIn) -->
<meta property="og:site_name" content="YourCompany">
<meta property="og:title" content="Process Safety & Oilfield Services — YourCompany">
<meta property="og:description" content="Gas detection, fire protection, well intervention, water treatment and instrumentation solutions — deployment, calibration & support.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.horizonsegment.com/">
<meta property="og:image" content="https://www.horizonsegment.com/assets/images/logo.png">
<meta property="og:image:alt" content="YourCompany process safety team at work">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Process Safety & Oilfield Services — YourCompany">
<meta name="twitter:description" content="Gas detection, fire protection, well intervention and instrumentation solutions.">
<meta name="twitter:image" content="https://www.horizonsegment.com/assets/images/logo.png">

<!-- Canonical & icons -->
<link rel="icon" href="assets/images/logo.png" type="image/png" sizes="32x32">
<link rel="apple-touch-icon" href="assets/images/logo.png">

<!-- Preconnect & preload for performance -->
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preload" as="image" href="assets/images/hero-lcp.jpg">
<link rel="preload" as="style" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<!-- Fonts - use font-display swap in CSS -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

<!-- Structured data (Website & Organization) - replace placeholders below -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://www.horizonsegment.com.com/#org",
      "name": "HorizonSegment",
      "url": "https://www.horizonsegment.com/",
      "logo": "https://www.horizonsegment.com/assets/images/logo.png",
      "contactPoint": [{
        "@type": "ContactPoint",
        "telephone": "+234-708-433-1576",
        "contactType": "customer service",
        "areaServed": "NG"
      }]
    },
    {
      "@type": "WebSite",
      "@id": "https://www.horizonsegment.com/#website",
      "url": "https://www.horizonsegment.com/",
      "name": "HorizonSegment",
      "publisher": { "@id": "https://www.horizonsegment.com/#org" }
    }
  ]
}
</script>

<!-- CSS/JS (keep critical CSS inline if possible; defer non-critical JS) -->


<style>
  
  /* ========== HERO: mobile responsive overrides ========== */

/* Default desktop behavior (kept intact) */
@media (min-width: 992px) {
  
}

/* Mobile & tablet: breakpoint <= 991.98px */

  /* ensure smoothness on reduced motion */
  @media (prefers-reduced-motion: reduce) {
    .logo-track { animation: none; }
  }
  .btn-cta {
  background-color: #F12F20;
  color: #FFFFFF;
  font-family: 'Montserrat', sans-serif;
  font-weight: 600;
  text-transform: uppercase;
  padding: 12px 24px;
  border-radius: 8px;
  transition: background-color 0.3s ease;
}

  /* image object-fit fallback for older browsers */
  .object-cover { object-fit: cover; }

  /* small style tweaks for cards/forms/buttons */
  .btn-primary { background-color: var(--color-brand-primary); border-color: var(--color-brand-primary); }
  .btn-primary:hover { background-color: #082a63; border-color:#082a63; }
  .btn-light.text-danger { color: var(--#f12f20); }

  /* responsive logo sizing */
  @media (min-width: 1200px) {
    .logo-track img.logo-item { height: 60px; }
  }
  @media (max-width: 575.98px) {
    .logo-track img.logo-item { height: 40px; }
  }

  /* tiny shadow for cards on hover */
  .card:hover { box-shadow: 0 18px 40px rgba(11,61,145,0.06); transform: translateY(-6px); transition: transform .18s ease, box-shadow .18s ease; }



  .logos-section {
    padding: 60px 0;
    background-color: #f8f9fa; /* light background */
  }

  .logos-section h2 {
    text-align: center;
    font-weight: 600;
    color: #0d47a1;
    margin-bottom: 40px;
  }

  .client-logo {
    max-height: 70px;
    width: auto;
    object-fit: contain;
    transition: all 0.3s ease;
  }

  .client-logo:hover {
    filter: grayscale(0%);
    transform: scale(1.05);
  }



  :root {
    --marquee-duration: 20s; /* speed: lower = faster, higher = slower */
    --logo-height-sm: 40px;
    --logo-height-md: 48px;
    --logo-height-lg: 64px;
  }

  .logo-marquee { position: relative; }

  /* Each track is a flex row; we animate the first track (both move together) */
  .logo-tracked {
    gap: 1.75rem; /* space between logos */
    padding: 0.75rem 2rem;
    align-items: center;
    display: flex;
    animation: marquee var(--marquee-duration) linear infinite;
  }
  

  /* Logo sizing and containment */
  .logo-item {
    height: 8rem;
    width: auto;
    display: block;
    object-fit: contain;
    opacity: 1;
    transition: filter .24s ease, transform .18s ease, opacity .18s ease;
  }
  .logo-item:hover {
    filter: none;
    transform: translateY(-4px);
    opacity: 1;
  }

  /* responsive logo sizes */
  @media (max-width: 575.98px) {
    .logo-item { height: var(--logo-height-sm); }
    .logo-track { gap: 1rem; padding-left: 1rem; padding-right: 1rem; }
  }
  @media (min-width: 992px) {
    .logo-item { height: var(--logo-height-lg); }
    .logo-track { gap: 2rem; }
  }

  /* duplicated track sits inline so moving -50% will loop seamlessly */
  .logo-track + .logo-track { margin-left: -2rem; }

  /* marquee animation moves left by 50% (because track is duplicated) */
  @keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }

  /* pause on hover for accessibility */
  .logo-marquee:hover .logo-track { animation-play-state: paused; }

  /* reduce motion preference */
  @media (prefers-reduced-motion: reduce) {
    .logo-track { animation: none; }
  }
   /* Keep card image rounded on small screens */
  .spec-card img { border-radius: .375rem; }

  /* ensure table scroll on xs */
  #spec-sheet-display-area .table-responsive { overflow-x: auto; }

  /* small visual tweaks */
  .spec-card .card-body { padding: 1rem; }
  .spec-card th { width: 40%; min-width: 130px; background: #fbfbfb; font-weight:600; }
  .spec-card td { vertical-align: middle; }

  /* object-cover fallback for browsers that don't support object-fit */
  .object-cover { object-fit: cover; }

  /* responsive limits */
  @media (max-width: 575.98px) {
    .spec-card img { max-height: 160px; object-fit: cover; }
  }
  @media (min-width: 576px) {
    .spec-card img { max-height: 240px; object-fit: cover; }
  }





 /* Ensure no prior rules force slides to full width */
  .mySwiper, .mySwiper .swiper-wrapper, .mySwiper .swiper-slide { box-sizing: border-box; }
  .mySwiper { width:100%; }
  .mySwiper .swiper-slide { display:flex; justify-content:center; align-items:stretch; }

  /* testimonial card look */
  .testimonial-card {
    background: #fff;
    border-radius: 12px;
    padding: 10px;
    min-height: 50px;
    max-width: 800px;
    width:100%;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    transition: transform .28s ease, box-shadow .28s ease;
  }
  .testimonial-card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(0,0,0,0.4); }
  .testimonial-text { color:#fff; font-style:italic; line-height:1.4; margin-bottom:0.75rem; }
  .testimonial-name { color:#fff; font-weight:700; margin-top:8px; }
  .testimonial-role { color:#e9eef7; font-size:0.9rem; }

  /* overlay & container visuals (keep as your design) */
  .testimonials-section { position:relative; padding:3.5rem 0; background: url("assets/images/s2.jpg") center/cover no-repeat; background-attachment: fixed; }
  .testimonials-section .overlay { position:absolute; inset:0; background:rgba(0,0,0,0.85); z-index:1; }
  .testimonials-section .container { position:relative; z-index:2; color:#fff; }

  /* swiper controls */
  .swiper-button-next, .swiper-button-prev { color:#fff; background:rgba(0,0,0,0.25); border-radius:8px; width:42px; height:42px; display:flex; align-items:center; justify-content:center; }
  .swiper-pagination-bullet { background: rgba(255,255,255,0.85); opacity:1; }
  .swiper-pagination-bullet-active { background: #E2001A; }

  /* responsive tweaks (optional) */
  @media (max-width:991.98px) { .testimonial-card { min-height:150px; } }
  @media (max-width:575.98px) { .testimonial-card { min-height:140px; } }



  /* Career page */
        /* 1. Core Typography */
        .career { 
            font-family: 'Source Sans 3', sans-serif; 
            color: #212529;
            background-color: #F4F6F8; /* bg-light-gray */
        }
        .career h1, .career h2, .career h3, .career h4, .career h5, .career h6, .career .font-montserrat { 
            font-family: 'Montserrat', sans-serif; 
            font-weight: 700;
        }

        /* 2. Brand Colors (Helper Classes) */
        .text-horizon-blue { color: #22338B; }
        .bg-horizon-blue { background-color: #22338B; }
        .border-horizon-blue { border-color: #22338B !important; }
        
        .text-segment-red { color: #F12F20; }
        .bg-segment-red { background-color: #F12F20; }

        .bg-light-gray { background-color: #F4F6F8; }

        /* 3. Primary Button (CTA) - Renamed to avoid conflicts */
        .btn-segment-red-cta {
            display: inline-block;
            background-color: #F12F20; /* bg-segment-red */
            color: #FFFFFF;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            padding: 12px 32px;
            font-size: 0.875rem;
            border-radius: 8px; /* .rounded-lg */
            transition: background-color 0.3s ease;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-segment-red-cta:hover {
            background-color: #F24537; /* hover:bg-flame-orange */
            color: #FFFFFF;
        }

        /* 4. Custom List Styles (for culture section) */
        .culture-list .list-group-item {
            border: none; /* Remove default borders */
            padding-left: 0;
            padding-right: 0;
            padding-bottom: 1.25rem; /* Equivalent to space-y-5 */
        }
        .culture-list .list-group-item:last-child {
             padding-bottom: 0;
        }
        .culture-list svg {
            width: 24px;
            height: 24px;
            stroke-width: 2.5px;
        }


        /* Partnership Section */
        /* 1. Core Typography */
        .partner { 
            font-family: 'Source Sans 3', sans-serif; 
            color: #212529;
            background-color: #F4F6F8; /* bg-light-gray */
        }
        .partner h1, .partner h2, .partner h3, .partner h4, .partner h5, .partner h6, .font-montserrat { 
            font-family: 'Montserrat', sans-serif; 
            font-weight: 700;
        }

        /* 2. Brand Colors (Helper Classes) */
        .text-horizon-blue { color: #22338B; }
        .bg-horizon-blue { background-color: #22338B; }
        .border-horizon-blue { border-color: #22338B !important; }
        
        .text-segment-red { color: #F12F20; }
        .bg-segment-red { background-color: #F12F20; }
        .text-flame-orange { color: #F24537; }

        .bg-light-gray { background-color: #F4F6F8; }

        /* 3. Primary Button (CTA) */
        .btn-segment-red-cta {
            display: inline-block;
            background-color: #F12F20; /* bg-segment-red */
            color: #FFFFFF;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            padding: 12px 32px;
            font-size: 0.875rem;
            border-radius: 8px; /* .rounded-lg */
            transition: background-color 0.3s ease;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-segment-red-cta:hover {
            background-color: #F24537; /* hover:bg-flame-orange */
            color: #FFFFFF;
        }

        /* 4. Custom List Styles (for culture section) */
        .styled-list .list-group-item {
            border: none; /* Remove default borders */
            padding-left: 0;
            padding-right: 0;
            padding-bottom: 1.25rem; /* Equivalent to space-y-5 */
        }
        .styled-list .list-group-item:last-child {
             padding-bottom: 0;
        }
        .styled-list svg {
            width: 24px;
            height: 24px;
            stroke-width: 2.5px;
        }


        /* article page */
        /* 1. Brand Fonts & Colors */
        .article { 
            font-family: 'Source Sans 3', sans-serif; 
            color: #212529; 
            background-color: #F4F6F8; /* Light gray background */
        }
        .article h1, .article h2, .article h3, .article h4, .article h5, .article h6, .font-montserrat { 
            font-family: 'Montserrat', sans-serif; 
        }
        .text-horizon-blue { color: #22338B; }
        .bg-horizon-blue { background-color: #22338B; }
        .text-segment-red { color: #F12F20; }
        .bg-segment-red { background-color: #F12F20; }
        .bg-light-gray { background-color: #F4F6F8; }

        /* 2. Custom Button Style (from original .btn-secondary) */
        .btn-horizon-primary {
            background-color: #22338B;
            color: #FFFFFF;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            border: none;
        }
        .btn-horizon-primary:hover { 
            background-color: #2a3e9a; 
            color: #FFFFFF;
        }

        /* 3. Main Insights Modal (Table of Contents) Styles */
        #insights-modal-toc .list-group-item {
            padding: 1rem;
            transition: background-color 0.2s ease-in-out;
        }
        #insights-modal-toc .list-group-item:hover {
            background-color: #F4F6F8; /* bg-light-gray */
        }
        #insights-modal-toc .open-article-btn {
            display: inline-block;
            margin-top: 0.5rem;
            color: #F12F20; /* Segment Red */
            font-weight: bold;
            font-size: 0.875rem; 
            text-decoration: none;
        }
        #insights-modal-toc .list-group-item:hover .open-article-btn {
            text-decoration: underline;
        }
        #insights-modal-toc .list-group-item h3 {
             font-size: 1.15rem; /* Slightly larger than default */
        }

        /* 4. Article Modal Styles */
        .article-modal .modal-body {
            padding: 0; /* Remove all padding from modal-body */
            position: relative; /* For positioning the close button */
        }
        
        /* Custom close button positioned over the header */
        .article-modal-close {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            z-index: 110;
            /* Bootstrap's white 'x' button */
            filter: invert(1) grayscale(100) brightness(200%); 
        }
        .article-modal-close:hover {
            filter: invert(1) grayscale(100) brightness(150%);
        }

        /* 5. Article Header (Image/Overlay) */
        .article-header {
            position: relative;
            padding: 3rem 2rem;
            min-height: 250px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            background-size: cover;
            background-position: center;
            /* Match Bootstrap's modal top-corner rounding */
            border-radius: var(--bs-modal-inner-border-radius) var(--bs-modal-inner-border-radius) 0 0;
        }
        .article-header-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(34, 51, 139, 0.7); /* Horizon Blue with 70% opacity */
            border-radius: var(--bs-modal-inner-border-radius) var(--bs-modal-inner-border-radius) 0 0;
            z-index: 1;
        }
        .article-header h2, .article-header p {
            position: relative; /* Ensure text is above overlay */
            z-index: 2;
        }
        .article-header h2 { 
            font-size: 1.75rem; /* fs-3 */
            font-weight: 700;
        }
        .article-header p {
            color: rgba(255, 255, 255, 0.75); /* text-gray-300 equivalent */
        }

        /* 6. Article Body (Text Content) */
        .article-body {
            padding: 2rem;
        }
        .article-body h5 {
            font-family: 'Montserrat', sans-serif; 
            font-weight: 700; 
            font-size: 1.25rem; /* fs-5 */
            color: #22338B; 
            margin-top: 1.5rem; 
            margin-bottom: 0.5rem;
            border-bottom: 2px solid #F4F6F8; 
            padding-bottom: 0.5rem;
        }
        .article-body p { 
            margin-bottom: 1rem; 
            line-height: 1.6; 
        }
        .article-body ul { 
            list-style-type: disc; 
            margin-left: 1.5rem; /* Replicates Tailwind's ml-6 */
            margin-bottom: 1rem; 
            padding-left: 1rem; /* Bootstrap list-style fix */
        }

        /* Industries Section */
        /* 1. Core Typography */
        .industries { 
            font-family: 'Source Sans 3', sans-serif; 
            color: #212529;
            background-color: #F4F6F8; /* bg-light-gray */
        }
        .industries h1, .industries h2, .industries h3, .industries h4, .industries h5, .industries h6, .font-montserrat { 
            font-family: 'Montserrat', sans-serif; 
            font-weight: 700;
        }

        /* 2. Brand Colors */
        .text-horizon-blue { color: #22338B; }
        .bg-horizon-blue { background-color: #22338B; }
        .border-horizon-blue { border-color: #22338B !important; }
        
        .text-segment-red { color: #F12F20; }
        .bg-segment-red { background-color: #F12F20; }
        .text-danger { color: #ef4444 !important; } /* Obligatory asterisk */

        .bg-light-gray { background-color: #F4F6F8; }

        /* 3. Primary Button (CTA) */
        .btn-segment-red-cta {
            display: inline-block;
            background-color: #F12F20; /* bg-segment-red */
            color: #FFFFFF;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            padding: 12px 32px;
            font-size: 0.875rem;
            border-radius: 8px; /* rounded-lg */
            transition: background-color 0.3s ease;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-segment-red-cta:hover {
            background-color: #F24537; /* hover:bg-flame-orange */
            color: #FFFFFF;
        }
        
        /* 4. Tab Navigation Styles */
        .nav-tabs {
            border-bottom: 1px solid #dee2e6;
        }
        .nav-tabs .nav-link {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            text-align: center;
            color: #6b7280; /* text-gray-500 */
            border: none;
            border-bottom: 4px solid transparent;
            padding: 1rem 0.5rem;
        }
        .nav-tabs .nav-link.active {
            color: #22338B; /* text-horizon-blue */
            border-color: #22338B; /* border-horizon-blue */
            background-color: #fff;
        }
        .nav-tabs .nav-link:not(.active):hover {
            color: #111827; /* text-gray-900 */
            background-color: #f9fafb; /* bg-gray-50 */
            border-color: transparent;
        }
        
        /* 5. Hero & Content Styling */
        .hero-section {
            position: relative;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            border-radius: 0.5rem 0.5rem 0 0; /* rounded-t-lg */
            overflow: hidden;
        }
        .hero-img-blur {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: blur(4px); /* blur-sm equivalent */
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background-color: rgba(34, 51, 139, 0.8); /* bg-horizon-blue bg-opacity-80 */
        }
        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 800px; /* max-w-3xl */
        }
        
        /* 6. Solution Card Style */
        .card-solution {
            border-top: 4px solid #22338B;
            height: 100%; /* Make cards in a row equal height */
        }
 


@media (max-width: 920px) {
  .hero-side h1 { padding-left: 7rem;  }
  .hero-side p { padding-left: 7rem; }
}

@media (max-width: 500px) {
  .hero-side h1 { font-size: 5rem;  }
  .hero-side p { padding-left: 7rem; }
  .hero .btn.btn-lg { font-size: 0.9rem; padding: 10px 14px; }
}

        /* article page */
         /* 1. Core Typography */
        .article { 
            font-family: 'Source Sans 3', sans-serif; 
            color: #212529;
            background-color: #F4F6F8; /* bg-light-gray */
        }
        .article h1, .article h2, .article h3, .article h4, .article h5, .article h6, .font-montserrat { 
            font-family: 'Montserrat', sans-serif; 
            font-weight: 700;
        }

        /* 2. Brand Colors */
        .text-horizon-blue { color: #22338B; }
        .bg-horizon-blue { background-color: #22338B; }
        .border-horizon-blue { border-color: #22338B; }
        
        .text-segment-red { color: #F12F20; }
        .bg-segment-red { background-color: #F12F20; }

        .text-flame-orange { color: #F24537; }
        .text-orange { color: #f59324; }

        .bg-light-gray { background-color: #F4F6F8; }

        /* 3. Article Card Link */
        .read-article-link {
            display: inline-block;
            margin-top: 0.75rem; /* mt-3 */
            color: #F12F20; /* text-segment-red */
            font-weight: bold;
            font-size: 0.875rem; /* text-sm */
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .read-article-link:hover {
            text-decoration: underline;
            color: #F24537; /* text-flame-orange */
        }
        
        /* 4. Article Card Image */
        .article .card-img-top {
             height: 224px; /* 14rem / h-56 */
             object-fit: cover;
        }

        /* 5. Modal Styles (Replicating Tailwind design) */
        .article-modal .modal-body {
            padding: 0; /* Remove default padding */
        }
        .article-header {
            position: relative;
            padding: 3rem 2rem;
            min-height: 250px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            background-size: cover;
            background-position: center;
            border-radius: var(--bs-modal-inner-border-radius) var(--bs-modal-inner-border-radius) 0 0;
        }
        .article-header-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(34, 51, 139, 0.7); /* Horizon Blue with 70% opacity */
            border-radius: var(--bs-modal-inner-border-radius) var(--bs-modal-inner-border-radius) 0 0;
            z-index: 1;
        }
        .article-header h2, .article-header p {
            position: relative; /* Ensure text is above overlay */
            z-index: 2;
        }
        .article-header h2 { font-size: 1.75rem; }
        .article-body {
             padding: 2rem; /* Padding for the text content below header */
        }
        .article-body h5 {
            font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 1.25rem;
            color: #22338B; margin-top: 1.5rem; margin-bottom: 0.5rem;
            border-bottom: 2px solid #F4F6F8; padding-bottom: 0.5rem;
        }
        .article-body p { margin-bottom: 1rem; line-height: 1.6; }
        .article-body ul { list-style-type: disc; margin-left: 1.5rem; margin-bottom: 1rem; padding-left: 1rem; }
        .article-body li { margin-bottom: 0.5rem; }

        .article-modal .btn-close {
            position: absolute; 
            top: 1rem; 
            right: 1.5rem;
            z-index: 110;
            filter: invert(1) grayscale(100) brightness(200%); /* Make it white */
        }
        .article-modal .btn-close:hover {
            filter: invert(1) grayscale(100) brightness(150%);
        }
        /* about us */
        /* ---------- Layout fixes & visual polish ---------- */
.text-horizon-blue { color: #22338B; }
.text-segment-red { color: #E2001A; }

.core-values-section {
  padding: 4rem 0;
  background-color: #f8fafc;
}
.core-values-section .section-title {
  font-family: 'Montserrat', sans-serif;
  font-weight: 800;
  color: #22338B;
  font-size: 2rem;
  margin-bottom: 0.35rem;
}
.core-values-section .section-sub {
  color: #6b7280;
  max-width: 920px;
  margin: 0 auto 2rem;
}

/* Use Bootstrap row-cols for equal columns. Cards must be h-100 to match heights. */
.values-row { gap: 1.25rem; }
.value-card {
  background: #ffffff;
  border-radius: 12px;
  padding: 22px;
  border: 1px solid rgba(19,59,122,0.06);
  box-shadow: 0 10px 30px rgba(19,59,122,0.04);
  transition: transform .22s ease, box-shadow .22s ease;
  display: flex;
  flex-direction: column;
  justify-content: center;
  height: 100%;
}
.value-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 50px rgba(19,59,122,0.12);
}
.value-title {
  font-family: 'Montserrat', sans-serif;
  font-weight: 700;
  color: #22338B;
  margin-bottom: 0.5rem;
  font-size: 1.05rem;
}
.value-desc { color: #6b7280; line-height: 1.6; }

/* Mission & Vision polish */
.mission-vision .card {
  border-radius: 12px;
  box-shadow: 0 8px 28px rgba(19,59,122,0.06);
  height: 100%;
}
.mission-vision h3 { color:#22338B; font-weight:700; }
.mission-vision p { color:#4b5563; }

/* Team cards equal height and spacing */
.team-grid .team-card {
  height: 100%;
  border-radius: 12px;
  transition: transform .22s ease, box-shadow .22s ease;
  background: #fff;
  padding: 18px;
  box-shadow: 0 8px 28px rgba(19,59,122,0.06);
}
.team-grid .team-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 50px rgba(19,59,122,0.10);
}
.team-img { width:120px; height:120px; object-fit:cover; }

/* Small screens adjustments */
@media (max-width: 575.98px) {
  .core-values-section { padding: 2.25rem 0; }
  .core-values-section .section-title { font-size: 1.5rem; }
}

/* Legal framework */
.legal { 
            font-family: 'Source Sans 3', sans-serif; 
            color: #212529;
            background-color: #F4F6F8; /* bg-light-gray */
        }
        .legal h1, .legal h2, .legal h3, .legal h4, .legal h5, .legal h6, .font-montserrat { 
            font-family: 'Montserrat', sans-serif; 
            font-weight: 700;
        }

        /* 2. Brand Colors */
        .text-horizon-blue { color: #22338B; }
        .bg-horizon-blue { background-color: #22338B; }
        .border-horizon-blue { border-color: #22338B !important; }
        
        .text-segment-red { color: #F12F20; }
        .bg-segment-red { background-color: #F12F20; }

        .bg-light-gray { background-color: #F4F6F8; }
        
        /* 3. Legal Document Styling */
        .legal-content h3 {
            font-size: 1.25rem; /* fs-5 */
            font-weight: 600;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
            color: #22338B; /* text-horizon-blue */
            border-bottom: 1px solid #dee2e6; /* border-gray-200 */
            padding-bottom: 0.5rem;
        }
        .legal-content h4 {
             font-size: 1.125rem; /* fs-6 */
             font-weight: 600;
             margin-top: 1rem;
             margin-bottom: 0.5rem;
             color: #343a40; /* text-gray-800 */
        }
        .legal-content p {
            margin-bottom: 1rem;
            line-height: 1.6;
            color: #495057; /* text-gray-700 */
        }
        .legal-content ul {
            /* list-style-type: disc; */ /* Bootstrap default */
            margin-left: 1.5rem; /* Adjust as needed */
            margin-bottom: 1rem;
            padding-left: 1rem; /* Bootstrap list padding */
            color: #495057; /* text-gray-700 */
        }
        .legal-content li {
            margin-bottom: 0.5rem;
        }
  
</style>
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top clean-navbar" style=" color: #22338b;">
    <div class="container-fluid px-lg-5">
      <!-- Brand -->
      <a class="navbar-brand d-flex align-items-center" href="#home">
        <img src="assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:60px;">
      </a>

      <!-- Hamburger / Mobile -->
      <button class="navbar-toggler custom-toggler collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="toggler-icon"></span>
      <span class="toggler-icon"></span>
      <span class="toggler-icon"></span>
    </button>

      <!-- Links -->
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto align-items-lg-center mb-2 mb-lg-0">

          <li class="nav-item">
            <a class="nav-link active" href="/#home">Home</a>
          </li>

          <!-- About -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="/about"
               id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              About Us
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="aboutDropdown">
              <li><a class="dropdown-item" href="/about">Our Story</a></li>
              <li><a class="dropdown-item" href="/about">Core Values</a></li>
              <li><a class="dropdown-item" href="/about">Leadership Team</a></li>
            </ul>
          </li>

          <!-- Solutions -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="solutionsDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Solutions
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="solutionsDropdown">
              <li><a class="dropdown-item" href="/solutions/oil-and-gas-services">Oil & Gas Services</a></li>
              <li><a class="dropdown-item" href="/solutions/process-safety-services">Process Safety Solutions</a></li>
              <li><a class="dropdown-item" href="/solutions/smart-solution-services">Smart Energy & Surveillance</a></li>
              <li><a class="dropdown-item" href="/solutions/industrial-procurement-services">Industrial Procurement</a></li>
            </ul>
          </li>

          <!-- Products -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Products
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="productsDropdown">
              
              <li><a class="dropdown-item" href="/products">product-catalog</a></li>
              <li><a class="dropdown-item" href="/products#specification">Product Specification Sheet</a></li>
            </ul>
          </li>

          <!-- Industries -->
          <li class="nav-item dropdown">
            <a class="nav-link" href="/industries">Industries</a>
            
          </li>

          <li class="nav-item">
            <a class="nav-link" href="/projects">Projects</a>
          </li>

          <!-- Stakeholders -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="stakeholdersDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Stakeholders
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="stakeholdersDropdown">
              <li><a class="dropdown-item" href="#stakeholders-clients">Clients & Partners</a></li>
              <li><a class="dropdown-item" href="/career">Careers Portal</a></li>
              <li><a class="dropdown-item" href="/partnership">Partnership Portal</a></li>
            </ul>
          </li>

          <!-- Resources -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="resourcesDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Resources
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="resourcesDropdown">
              <li>
                <a class="dropdown-item" href="/articles">Industry Insight</a>
              </li>

              <li><a class="dropdown-item" href="#resources">Gallery</a></li>
              <li><a class="dropdown-item" href="#resources">Downloads Library</a></li>
            </ul>
          </li>

          <!-- Contact button -->
          <li class="nav-item ms-lg-3">
            <a style="background-color: #F12F20;
  color: #FFFFFF;
  font-family: 'Montserrat', sans-serif;
  font-weight: 600;
  text-transform: uppercase;
  padding: 12px 24px;
  border-radius: 8px;
  transition: background-color 0.3s ease;" href="#contact" class="btn btn-cta px-3">Contact Us</a>
          </li>

        </ul>
      </div>
    </div>
  </nav>
</header>

<!-- CUSTOM CSS: remove boxes/lines, ensure clean hover, no underline -->









  <!-- Page Content Starts -->
  <main class="pt-5 mt-5">
