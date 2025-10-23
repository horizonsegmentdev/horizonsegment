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

  <link rel="apple-touch-icon" href="../assets/images/logo.png">
  <link rel="shortcut icon" href="../assets/images/logo.png">

  <!-- Google Fonts -->
  <!-- Google Font: Montserrat -->
  <!-- <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet"> -->

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <!-- Font Awesome for Arrow -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="../css/styles.css">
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
<link rel="icon" href="../assets/images/logo.png" type="image/png" sizes="32x32">
<link rel="apple-touch-icon" href="../assets/images/logo.png">

<!-- Preconnect & preload for performance -->
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preload" as="image" href="../assets/images/hero-lcp.jpg">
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
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  
    :root{
    --hero-height-mobile: 520px;
    --hero-height-desktop: 680px;
    --brand-blue: #0b3d91;
    --accent-red: #e2001a;
  }

    h1 { font-size: 2.5rem; font-weight: 700; color: #22338B; }
        h2 { font-size: 2.0rem; font-weight: 700; color: #22338B; }
        h3 { font-size: 1.5rem; font-weight: 600; color: #212529; }
        h4 { font-size: 1.125rem; font-weight: 600; color: #212529; text-transform: uppercase;}
        p { font-size: 1.0rem; line-height: 1.6; margin-top: 0;
  margin-bottom: 1rem; color: #212529; font-weight: 400;}


  /* hero container sizing */
  #home .hero-media { overflow: hidden; }

  /* make hero images cover and sit beneath content */
  .hero-img {
    object-fit: cover;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 1;
    transition: opacity .8s ease-in-out;
  }

  /* cross-fade second image on desktop */
  .hero-img.fade-on-desktop {
    opacity: 0;
    animation: crossfade 12s ease-in-out infinite;
  }

  @keyframes crossfade {
    0%   { opacity: 0; }
    10%  { opacity: 1; }
    45%  { opacity: 1; }
    55%  { opacity: 0; }
    100% { opacity: 0; }
  }

  /* Respect reduced motion preference */
  @media (prefers-reduced-motion: reduce) {
    .hero-img.fade-on-desktop { animation: none; opacity: 1; }
  }

  /* layout height adjustments */
  .container.py-6 { padding-top: 4.5rem; padding-bottom: 4.5rem; }
  #home > div[style] { /* the spacer div to set min height */
    height: var(--hero-height-mobile);
  }

  @media (min-width: 768px) {
    .container.py-6 { padding-top: 6rem; padding-bottom: 6rem; }
  }

  @media (min-width: 992px) {
    #home > div[style] { height: var(--hero-height-desktop); }
    .display-6 { font-size: 2.25rem; } /* small desktop */
    .display-md-4 { font-size: 3rem; }  /* larger desktop */
  }

  /* text colors & button */
  .btn-primary {
    background-color: var(--accent-red);
    border: none;
    padding: 0.75rem 1.25rem;
    font-weight: 700;
  }
  .btn-primary:hover, .btn-primary:focus {
    background-color: #bf0014;
  }

  /* ensure contrast for small viewports */
  @media (max-width: 575.98px) {
    .lead { font-size: 0.98rem; }
    .display-6 { font-size: 1.6rem; }
  }

  /* optional: make badge text slightly smaller on mobile */
  .badge { font-size: 0.95rem; }

  /* ensure hero images remain behind content and clickable elements remain accessible */
  .hero-media { z-index: 1; position: absolute; top:0; left:0; }
  #home .bg-dark { z-index: 2; }
  .container.position-relative { z-index: 5; }

  /* service */
  /* make card images cover nicely */
  .card-img-top.object-cover { height: 220px; object-fit: cover; border-top-left-radius: .375rem; border-top-right-radius: .375rem; }

  /* subtle hover lift for both service and solution cards */
  .service-card, .hover-lift { transition: transform .18s ease, box-shadow .18s ease; }
  .service-card:hover, .hover-lift:hover { transform: translateY(-6px); box-shadow: 0 16px 30px rgba(11,61,145,0.06); }

  /* ensure equal-card height (image + body) */
  .card.h-100 { display: flex; flex-direction: column; }
  .card .card-body { flex: 1 1 auto; }

  /* responsive tweaks */
  @media (max-width: 767.98px) {
    .card-img-top.object-cover { height: 180px; }
  }
  @media (min-width: 1200px) {
    .card-img-top.object-cover { height: 260px; }
  }

  /* small image styling inside solutions overview */
  .card img[width] { object-fit: cover; width: 68px; height: 68px; }

  /* color overrides (optional) */
  .text-danger { color: #e2001a !important; }
  .btn-outline-danger { border-color: #e2001a; color: #e2001a; }
  .btn-outline-danger:hover { background-color: #e2001a; color: #fff; }

  /* accessibility: focus outlines */
  .card:focus-within { outline: 2px solid rgba(226,0,26,0.12); outline-offset: 4px; }

  :root {
    --brand-blue: #0b3d91;
    --accent-red: #e2001a;
  }

  /* Logo marquee */
  .logo-marquee { position: relative; }
  .logo-track {
    display: flex;
    align-items: center;
    gap: 2.25rem;
    padding-left: 2rem;
    padding-right: 2rem;
    animation: marquee 20s linear infinite;
  }
  .logo-track img.logo-item {
    height: 48px;
    width: auto;
    filter: grayscale(100%);
    opacity: .85;
    transition: filter .25s ease, opacity .25s ease, transform .25s ease;
  }
  .logo-track img.logo-item:hover {
    filter: none;
    opacity: 1;
    transform: translateY(-4px);
  }

  /* duplicate track sits inline for seamless loop */
  .logo-marquee .logo-track + .logo-track { margin-left: -2rem; }

  /* pause on hover */
  .logo-marquee:hover .logo-track { animation-play-state: paused; }

  @keyframes marquee {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-50%); } /* move by half because duplicated set */
  }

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
  .btn-primary { background-color: var(--brand-blue); border-color: var(--brand-blue); }
  .btn-primary:hover { background-color: #082a63; border-color:#082a63; }
  .btn-light.text-danger { color: var(--accent-red); }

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


    #testimonials .carousel-item { padding: 1.5rem 0; }
  #testimonials blockquote p { margin: 0; line-height: 1.45; color: #222; }
  #testimonials .carousel-indicators [data-bs-target] { width: 9px; height: 9px; border-radius: 50%; }
  @media (min-width: 992px) {
    #testimonials .fs-6 { font-size: 1.05rem; }
  }

  

   /* 1. Brand Fonts */
        body {
            font-family: 'Source Sans 3', sans-serif;
            color: #212529;
            background-color: #F4F6F8; /* Light gray background for the page */
        }
        h1, h2, h3, h4, h5, h6, .font-montserrat {
            font-family: 'Montserrat', sans-serif;
        }

        /* 2. Brand Colors */
        .text-horizon-blue { color: #22338B; }
        .bg-horizon-blue { background-color: #22338B; }
        .border-horizon-blue { border-color: #22338B !important; } /* Use !important to override Bootstrap */
        
        .text-segment-red { color: #F12F20; }
        .bg-segment-red { background-color: #F12F20; }

        /* 3. Custom Button Style */
        .btn-segment-red {
            background-color: #F12F20; /* Segment Red */
            color: #FFFFFF;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            padding: 10px 20px;
            border-radius: 8px; /* rounded-3 */
            border: none;
            transition: background-color 0.3s ease;
        }
        .btn-segment-red:hover {
            background-color: #F24537; /* Flame Orange */
            color: #FFFFFF;
        }

        /* 4. Spec Sheet Container Styles (from original) */
        /* These styles are applied to the container *inside* the modal body */
        .spec-sheet-container {
            background-color: white;
            padding: 2.5rem;
            margin: 0; /* No margin inside the modal */
            border-radius: 8px;
            max-width: 100%;
        }
        .spec-sheet-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #22338B; /* Horizon Blue border */
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .spec-sheet-header img {
            height: 48px; /* Adjust logo size */
        }
        .spec-sheet-title h2 {
            color: #22338B; /* Horizon Blue */
            font-size: 1.25rem; /* 20px - fs-5 */
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        .spec-sheet-title h3 {
            color: #212529; /* Off-black */
            font-size: 1.75rem; /* 28px - fs-3 */
            font-weight: 700;
        }
        .spec-sheet-container h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 1.25rem; /* 20px - fs-5 */
            color: #22338B; /* Horizon Blue */
            margin-top: 2rem;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e2e8f0; /* Light border */
        }
        
        /* 5. Table Styles (from original) */
        .spec-sheet-container table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            font-size: 0.95rem; /* Slightly smaller table text */
            border-color: #e2e8f0; /* Match original border color */
        }
        .spec-sheet-container th,
        .spec-sheet-container td {
            border: 1px solid #e2e8f0; /* Lighter border for table cells */
            padding: 0.75rem;
            text-align: left;
            vertical-align: top;
        }
        .spec-sheet-container th {
            background-color: #F4F6F8; /* Light Gray */
            font-weight: 600;
            width: 35%; /* Fixed width for header column */
        }
        .spec-sheet-container td {
            line-height: 1.5;
        }
        .spec-sheet-container table table th,
        .spec-sheet-container table table td {
             font-size: 0.875rem; /* Smaller nested table text */
        }
        
        /* 6. Modal & Print Styles */
        .modal-body {
             padding: 0; /* Let the spec sheet control its own padding */
             background-color: #F4F6F8; /* Match original page background */
        }
        /* When printing, hide everything except the modal body */
        @media print {
            body.modal-open {
                visibility: hidden; /* Hide the main page content */
            }
            .no-print {
                display: none !important; /* Hide dropdown */
            }
            .modal-backdrop {
                display: none !important; /* Hide the dark overlay */
            }
            .modal.show {
                position: static !important; /* Reset modal position */
                visibility: visible !important; /* Show the modal */
            }
            .modal-dialog {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                transform: none !important; /* Reset any transforms */
            }
            .modal-content {
                visibility: visible !important; /* Show modal content */
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
            }
            .modal-header, .modal-footer {
                display: none !important; /* Hide modal header/footer */
            }
            .modal-body {
                padding: 0 !important; /* No padding on the body */
            }
            .spec-sheet-container {
                box-shadow: none;
                border: none;
                margin: 0;
                max-width: 100%;
                border-radius: 0;
                padding: 1rem !important; /* Add padding for print */
            }
            h5 {
                padding-top: 1rem; /* Add space before section headers in print */
            }
            table {
                 page-break-inside: auto; /* Allow tables to break across pages if needed */
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
</style>
</head>
<body>

<header>
  <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top clean-navbar" style=" color: #22338b;">
    <div class="container-fluid px-lg-5">
      <!-- Brand -->
      <a class="navbar-brand d-flex align-items-center" href="#home">
        <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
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
            <a class="nav-link active" href="#home">Home</a>
          </li>

          <!-- About -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#"
               id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              About Us
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="aboutDropdown">
              <li><a class="dropdown-item" href="about">Our Story</a></li>
              <li><a class="dropdown-item" href="about#values">Core Values</a></li>
              <li><a class="dropdown-item" href="about#team">Leadership Team</a></li>
            </ul>
          </li>

          <!-- Solutions -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="solutionsDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Solutions
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="solutionsDropdown">
              <li><a class="dropdown-item" href="solutions/index?topic=oil-gas#oil-gas">Oil & Gas Support Services</a></li>
              <li><a class="dropdown-item" href="solutions/index?topic=process-safety#process-safety">Process Safety Solutions</a></li>
              <li><a class="dropdown-item" href="solutions/index?topic=smart-energy#smart-energy">Smart Energy & Surveillance</a></li>
              <li><a class="dropdown-item" href="solutions/index?topic=industrial-procurement#industrial-procurement">Industrial Procurement</a></li>
            </ul>
          </li>

          <!-- Products -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Products
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="productsDropdown">
              <li><a class="dropdown-item" href="products">Process Safety Equipment</a></li>
              <li><a class="dropdown-item" href="products">Smart Energy Systems</a></li>
              <li><a class="dropdown-item" href="products">Environmental Monitoring</a></li>
            </ul>
          </li>

          <!-- Industries -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="industriesDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Industries
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="industriesDropdown">
              <li><a class="dropdown-item" href="#industries">Oil & Gas</a></li>
              <li><a class="dropdown-item" href="#industries">Manufacturing & Industrial</a></li>
              <li><a class="dropdown-item" href="#industries">Hospitality & Commercial</a></li>
              <li><a class="dropdown-item" href="#industries">Residential & Estates</a></li>
            </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="#projects">Projects</a>
          </li>

          <!-- Stakeholders -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="stakeholdersDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Stakeholders
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="stakeholdersDropdown">
              <li><a class="dropdown-item" href="#stakeholders-clients">Clients & Partners</a></li>
              <li><a class="dropdown-item" href="#stakeholders-careers">Careers Portal</a></li>
              <li><a class="dropdown-item" href="#stakeholders-partnership">Partnership Portal</a></li>
            </ul>
          </li>

          <!-- Resources -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="resourcesDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              Resources
            </a>
            <ul class="dropdown-menu clean-dropdown" aria-labelledby="resourcesDropdown">
              <li><a class="dropdown-item" href="#resources">Industry Insights</a></li>
              <li><a class="dropdown-item" href="#resources">Case Studies</a></li>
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
