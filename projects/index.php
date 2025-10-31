<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="../assets/images/logo.png" type="image/png" sizes="32x32">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="apple-touch-icon" href="../assets/images/logo.png">
  <link rel="shortcut icon" href="../assets/images/logo.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="/css/styles.css">

  <meta property="og:site_name" content="Horizon Segment">
  <meta property="og:title" content="Case Study: Central Africa HWO Campaign for ENI & SNPC">
  <meta property="og:description" content="Case study showcasing Horizon Segment’s Hydraulic Workover (HWO) campaign for ENI Congo and SNPC in Pointe Noire, Congo Brazzaville.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://www.horizonsegment.com/">
  <meta property="og:image" content="https://www.horizonsegment.com/assets/images/logo.png">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Case Study: Central Africa HWO Campaign for ENI & SNPC">
  <meta name="twitter:description" content="Case study showcasing Horizon Segment’s Hydraulic Workover (HWO) campaign for ENI Congo and SNPC in Pointe Noire, Congo Brazzaville.">
  <meta name="twitter:image" content="https://www.horizonsegment.com/assets/images/logo.png">

</head>

<body>
  <?php include 'header.php'; ?>

  <main class="main pt-5 mt-3">

    <!-- NEW TOP HERO SECTION (inserted) -->
    <section id="industries-hero" class="position-relative text-white overflow-hidden hero-section">
      <div class="hero-media position-absolute w-100 h-100 top-0 start-0">
        <img src="../assets/images/beachland-project.jpeg" alt="Industries Image"
          class="hero-img position-absolute w-100 h-100 object-cover" />
      </div>

      <!-- dark overlay -->
      <div class="hero-overlay position-absolute w-100 h-100 top-0 start-0"></div>

      <!-- content -->
      <div class="section-spacing position-relative py-6" style="z-index: 5;">
        <div class="row hero">
          <div class="hero position-relative text-white d-flex ">
            <div class=" position-absolute top-0 start-0 w-100 h-100"></div>

            <div class="position-relative z-2">
              <div class="row">
                <div class="col-12 col-lg-8 hero-side">
                  <h1 class="display-4 fw-bold text-white" style="font-family: 'Montserrat' ">
                    Our Engineered Solutions for Your Industry's Unique Challenges
                  </h1>

                  <p class="lead my-3 text-light ">
                    From the complexities of the Oil & Gas sector to the safety demands of Hospitality, we deliver targeted expertise in Process Safety, Field Services, Automation, and Procurement across West & Central Africa.
                  </p>

                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </section>

    <!-- HERO SECTION (original) -->
    

    <!-- CASE STUDIES SECTION -->
    <section id="case-studies" class="py-5 bg-light">
      <div class="container">
        <h2 class="text-center header-second-lvl mb-4">Our Engineering Impact</h2>
        <p class="paragraph-heading text-muted text-center mx-auto mb-5" style="max-width: 800px;">
          Each project represents our commitment to excellence — from Oil & Gas workovers to Smart Energy
          deployments. Explore how our solutions drive safety, efficiency, and sustainability.
        </p>

        <div id="caseStudiesContainer" class="row g-4"></div>
      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>

  <!-- Dynamic Case Study Script -->
  <script>
  const caseStudies = {
    "case-1": {
      "title": "Case Study: Turnkey Process Safety System for Asharami Synergy",
      "client": "Asharami Synergy (A Sahara Group Company)",
      "location": "Calabar Depot, Nigeria",
      "services": "Process Safety Solutions, Turnkey Project Management",
      "image": "../assets/images/asharami-project.png",
      "link": "asharami-synergy"
    },
    "case-2": {
      "title": "Case Study: Integrated Safety & Control System for Tecno Power Solutions",
      "client": "Techno Power Solutions",
      "location": "Mowe Plant, Nigeria",
      "services": "Process Safety Solutions, System Integration",
      "image": "../assets/images/tecno.png",
      "link": "tecno-power-solutions"
    },
    "case-3": {
      "title": "Case Study: Site-Wide Process Safety Upgrade for Crown Flour Mill",
      "client": "Crown Flour Mill (A Division of Olam Agri)",
      "location": "Tincan Island, Apapa, Lagos",
      "services": "Process Safety Solutions, Industrial Procurement",
      "image": "../assets/images/olam-agri.png",
      "link": "crown-flour-mill"
    },
    "case-4": {
      "title": "Case Study: Advanced Water Quality Analysis for Godirra Chemicals",
      "client": "Godirra Chemicals Ltd.",
      "location": "Nigeria",
      "services": "Environmental Monitoring, Industrial Procurement",
      "image": "../assets/images/water-analyser.png",
      "link": "godirra-chemicals"
    },
    "case-5": {
      "title": "Case Study: Smart Energy & Security for Beachland Hospitality Group",
      "client": "Beachland Hospitality Group",
      "location": "Lagos, Nigeria",
      "services": "Smart Energy & Surveillance Solutions",
      "image": "../assets/images/beachland-project.jpeg",
      "link": "beachland-hospitality"
    },
    "case-6": {
      "title": "Case Study: Central Africa HWO Campaign for ENI & SNPC",
      "client": "ENI Congo & Société Nationale des Pétroles du Congo (SNPC)",
      "location": "Pointe Noire, Congo Brazzaville",
      "services": "Oil & Gas Support Services",
      "image": "../assets/images/oil-gas-hero.png",
      "link": "central-africa-hwo-campaign"
    }
  };

  const container = document.getElementById("caseStudiesContainer");

  Object.values(caseStudies).forEach(study => {
    const col = document.createElement("div");
    col.className = "col-12 col-md-6 col-lg-4";

    col.innerHTML = `
      <div class="card h-100 border-0 shadow-sm case-card">
        <img src="${study.image}" class="card-img-top" alt="${study.title}" loading="lazy">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title fw-bold text-dark mb-2">${study.title}</h5>
          <p class="text-muted mb-1"><i class="bi bi-geo-alt-fill "></i> ${study.location}</p>
          <p class="text-muted mb-1"><i class="bi bi-building "></i> ${study.client}</p>
          <p class="text-muted flex-grow-1"><i class="bi bi-tools "></i> ${study.services}</p>
          <a href="${study.link}" class="btn btn-cta mt-auto align-self-center px-4">View Details</a>
        </div>
      </div>
    `;
    container.appendChild(col);
  });
</script>
