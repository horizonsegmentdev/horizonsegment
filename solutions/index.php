<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Solutions — Horizon Segment</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --brand-blue: #0b3d91;
      --accent-red: #e2001a;
    }
    body { font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background:#ffffff; color:#111; }
    .hero { background: linear-gradient(0deg, rgba(13,27,42,0.04), rgba(13,27,42,0.04)); padding: 48px 0; }
    .service-title { color: var(--brand-blue); }
    .cap-card { transition: transform .18s ease, box-shadow .18s ease; }
    .cap-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(11,61,145,0.06); }
    .sidebar-nav .nav-link.active { border-left: 3px solid var(--accent-red); background:#fff; color:var(--brand-blue); }
    .detail-area { min-height: 52vh; }
    pre.json-preview { background:#0b1220; color:#dfefff; padding:12px; border-radius:6px; overflow:auto; font-size:12px; }
    @media (max-width: 991.98px) { .sidebar-nav { position: static; max-height: none; } }
  </style>
</head>
<body>

<!-- Page header / breadcrumbs -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="../assets/images/logo.png" alt="Horizon Segment" style="height:44px;margin-right:.6rem">
      <span class="fw-bold">Horizon Segment</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="solutions.html?topic=oil-gas">Solutions</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main -->
<main class="py-4">
  <div class="container">

    <!-- Top hero (populated from JSON 'home') -->
    <section id="hero" class="hero rounded-3 mb-4">
      <div class="row align-items-center gx-0">
        <div class="col-lg-8 p-5">
          <h1 id="heroHeadline" class="display-6 fw-bold"></h1>
          <p id="heroOverview" class="lead text-muted"></p>
          <div class="mt-3" id="heroLinks">
            <!-- Example "deep links" you can put on other pages:
                 <a class="btn btn-primary btn-sm" href="solutions.html?topic=oil-gas">Oil & Gas</a>
                 Replace index links to point to this page with ?topic= or # -->
          </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block p-4">
          <div class="card border-0 shadow-sm">
            <img id="heroImage" src="../assets/images/hero-solutions.jpg" alt="Horizon Segment" class="img-fluid rounded">
            <div class="card-body small text-muted">
              <strong>Quick jump:</strong>
              <div class="d-grid gap-2 mt-2">
                <a class="btn btn-outline-secondary btn-sm" href="solutions.html?topic=oil-gas">Oil & Gas Services</a>
                <a class="btn btn-outline-secondary btn-sm" href="solutions.html?topic=process-safety">Process Safety</a>
                <a class="btn btn-outline-secondary btn-sm" href="solutions.html?topic=smart-energy">Smart Energy & Surveillance</a>
                <a class="btn btn-outline-secondary btn-sm" href="solutions.html?topic=industrial-procurement">Industrial Procurement</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="row g-4">
      <!-- Left: Sidebar (list of topics) -->
      <aside class="col-12 col-lg-4">
        <div class="card sidebar-card shadow-sm">
          <div class="card-body">
            <h5 class="mb-3">Solutions</h5>
            <nav id="sidebarNav" class="nav flex-column sidebar-nav" aria-label="Solutions navigation">
              <!-- JS will populate these links from SOLUTIONS keys -->
            </nav>

            <hr>
            <div class="small text-muted">
              Tip: link from any page to <code>solutions.html?topic=key</code> or <code>solutions.html#key</code> to deep-link directly.
            </div>
          </div>
        </div>
      </aside>

      <!-- Right: Detail area (populated from JSON) -->
      <section class="col-12 col-lg-8">
        <div id="detail" class="card detail-area shadow-sm p-3">
          <div id="detailEmpty" class="text-center text-muted py-5">
            <p class="mb-1">No topic selected.</p>
            <p class="small mb-0">Use the left menu or deep-link via <code>?topic=</code> or <code>#</code>.</p>
          </div>

          <div id="detailContent" class="d-none">
            <header class="mb-3">
              <h2 id="detailTitle" class="service-title"></h2>
              <p id="detailSub" class="text-muted mb-1"></p>
              <p id="detailIntro" class="mb-0"></p>
            </header>

            <div id="detailCapabilities" class="row gy-3 mt-3"></div>

            <div id="detailMore" class="mt-4"></div>

            <div class="d-flex gap-2 mt-4">
              <a id="requestQuoteBtn" class="btn btn-primary" href="#">Request a Quote</a>
              <a id="openHashBtn" class="btn btn-outline-secondary" href="#" target="_self">Open as permalink</a>
            </div>
          </div>

          <!-- debug / raw JSON preview toggle -->
          <div class="mt-3">
            <button id="toggleRaw" class="btn btn-sm btn-quiet">Show JSON (debug)</button>
            <div id="rawPreview" class="mt-2 d-none">
              <pre id="rawJson" class="json-preview"></pre>
            </div>
          </div>
        </div>
      </section>
    </div>

  </div>
</main>

<!-- SOLUTIONS JSON: exact wording from your prompt -->
<script>
const SOLUTIONS = {
  "home": {
    "key": "home",
    "title": "Home Page",
    "heroHeadline": "We engineer future-ready systems for Africa's critical industries.",
    "heroOverview": "Horizon Segment delivers multidisciplinary engineering solutions in Oil & Gas, Process Safety, and Smart Energy & Surveillance, underpinned by a world-class industrial procurement and supply chain network.",
    "image": "assets/images/hero-solutions.jpg"
  },

  "oil-gas": {
    "key": "oil-gas",
    "title": "Oil & Gas Services",
    "headline": "Restoring Well Integrity. Maximizing Production Uptime.",
    "subHeadline": "We deliver safe, efficient, and reliable field support services that minimize non-productive time and optimize the entire project lifecycle for upstream and downstream operators.",
    "intro": "In the demanding environment of the oil and gas industry, operational excellence is paramount. Horizon Segment provides a comprehensive suite of technical support services designed to enhance well integrity, improve production efficiency, and ensure strict compliance with safety standards. Backed by our global partnerships and experienced field crews, we are your trusted partner for even the most complex field operations in West and Central Africa.",
    "capabilities": [
      {
        "title": "Hydraulic Workover Unit Operations",
        "text": "We deploy and operate state-of-the-art rigless Hydraulic Workover (HWO) units, providing a highly mobile and cost-effective alternative to conventional rigs. Our certified crews are experts in performing live well interventions, completions, and workovers, safely restoring and enhancing production with maximum efficiency."
      },
      {
        "title": "Tubular Running Services (TRS)",
        "text": "Our expert TRS crews ensure the integrity of your wellbore by providing flawless casing and tubing installation services. We utilize advanced torque-monitoring systems and follow strict API standards to guarantee proper make-up, preventing costly thread damage and ensuring a secure, leak-proof seal for the life of your well."
      },
      {
        "title": "Well Bore Cleanup & Conditioning",
        "text": "To ensure optimal production start-up and accurate logging data, our specialized teams deploy advanced tools and chemical solutions to meticulously clean the wellbore. We effectively remove drilling mud residue, debris, and scale, restoring hydraulic integrity and preparing the well for peak performance."
      },
      {
        "title": "Drilling Fluids, Solvents & Chemical Supplies",
        "text": "We provide a complete fluid management solution, not just a product delivery service. Our experts assist in the formulation, supply, and on-site management of high-performance drilling fluids, completion fluids, and specialty chemicals, all tailored to your specific reservoir conditions to optimize drilling performance and safety."
      },
      {
        "title": "Pumping Services",
        "text": "We deliver a comprehensive range of high-pressure pumping services crucial for well stimulation, pressure testing, and fluid circulation operations. Our reliable, well-maintained pump units and experienced operators provide the precise pressure and flow rates required to achieve your operational objectives safely and effectively."
      },
      {
        "title": "Spill Management & Waste Solutions",
        "text": "In line with our commitment to environmental stewardship, we offer rapid-response spill containment and cleanup services. Our solutions include the deployment of containment booms and the implementation of compliant waste segregation and disposal protocols, helping you minimize environmental impact and adhere to all regulatory standards."
      },
      {
        "title": "Fishing Operations & Supplies",
        "text": "When downhole obstructions threaten your operations, our fishing experts are deployed for swift and successful recovery. Using specialized tools and proven techniques, we efficiently retrieve lost or stuck equipment, clear the wellbore, and restore well access to minimize non-productive time."
      }
    ]
  },

  "process-safety": {
    "key": "process-safety",
    "title": "Process Safety Solutions",
    "headline": "Engineering for Unparalleled Process Safety and Compliance.",
    "subHeadline": "We design, manufacture, and install integrated process safety systems that provide automated, reliable protection for your people, assets, and the environment.",
    "intro": "In high-stakes industrial environments, safety is not an option—it is a foundational requirement. Horizon Segment is a leader in delivering end-to-end process safety solutions. From manufacturing our own advanced gas detection systems to engineering complex automated fire protection networks, we provide the turnkey solutions that ensure your operations meet the toughest international standards and give you complete peace of mind.",
    "capabilities": [
      {
        "title": "Gas Detection Systems",
        "text": "We engineer and install a fully integrated safety shield for your facility, centered around our reliable fixed and portable gas detection systems accompanied by control panels. These systems provide continuous, real-time monitoring and are programmed to trigger automated responses—from audible alarms and visual alerts to emergency ventilation or process shutdowns—proactively neutralizing threats before they escalate."
      },
      {
        "title": "Fire Protection Systems",
        "text": "We engineer intelligent, fully automated fire protection systems that actively respond to threats with precision. Upon the detection of a fire, the system instantly triggers high-decibel alarms to initiate evacuation protocols while simultaneously releasing the exact quantity of suppression agent—whether water or CO₂—required to extinguish the blaze before automatically stopping. Our comprehensive hydrant networks are powered by highly reliable, tri-function pump sets (electric, diesel, and jockey) for guaranteed readiness , while our advanced CO₂ clean-agent systems provide waterless protection for high-value, sensitive assets like control rooms and data centers.."
      },
      {
        "title": "Fire & Smoke Alarm Systems",
        "text": "Early warning is critical to life safety, which is why we install advanced, intelligent fire and smoke alarm systems using the latest detection technologies accompanied by control panels. These systems are designed for rapid and reliable threat identification and are seamlessly integrated with your facility's emergency response and evacuation plans."
      },
      {
        "title": "Instrumentation & Automation",
        "text": "We provide the central nervous system for your facility's safety and operational processes through turnkey PLC and SCADA system integration. By automating critical functions, we centralize control, reduce the potential for human error, and create intelligent, fail-safe systems that optimize both safety and efficiency."
      },
      {
        "title": "Environmental Monitoring",
        "text": "We provide specialized monitoring solutions for the telecommunications and energy sectors, focusing on the critical need to manage Electromagnetic Field (EMF) emissions. Our advanced systems are designed to continuously measure and analyze non-ionizing radiation levels from critical infrastructure such as cell towers and power transmission lines. By delivering precise, real-time data, we ensure that emissions remain well within safe, regulatory limits, protecting public health and ensuring our clients maintain their social and legal license to operate."
      },
      {
        "title": "Water Treatment & Analysis",
        "text": "Ensure your process water meets the most stringent quality standards with our high-precision water analysis solutions. We supply and commission advanced field and laboratory analyzers that provide real-time data, enabling you to maintain process integrity, ensure product quality, and meet all environmental compliance requirements."
      }
    ]
  },

  "smart-energy": {
    "key": "smart-energy",
    "title": "Smart Energy & Surveillance",
    "headline": "Intelligent Systems for a Secure and Efficient Future.",
    "subHeadline": "We deploy cutting-edge smart energy and AI-powered surveillance solutions that give you complete control, reduce operational costs, and provide proactive security for your most valuable assets.",
    "intro": "Welcome to the next generation of asset management. Horizon Segment delivers intelligent, integrated technology solutions for commercial, industrial, and high-end residential clients. Whether you seek energy independence with a smart solar system you can control from your phone, or you need to proactively secure your perimeter with AI-powered surveillance, our solutions provide unparalleled efficiency, security, and peace of mind.",
    "capabilities": [
      {
        "title": "Smart Inverter & Solar Systems",
        "text": "We empower you with true energy independence through custom-designed solar and smart inverter systems. These solutions not only provide clean and reliable power to drastically reduce utility costs but also offer complete control through intuitive mobile applications, allowing you to monitor production and consumption in real-time from anywhere."
      },
      {
        "title": "Hybrid Power Solutions",
        "text": "To guarantee 100% uninterrupted power for your home or business, we engineer intelligent hybrid energy systems. These solutions seamlessly integrate solar, high-capacity battery storage, and smart generators, intelligently switching between power sources to maximize efficiency, minimize fuel costs, and ensure you are never left in the dark during grid outages."
      },
      {
        "title": "AI-Powered Video Surveillance",
        "text": "Move beyond passive recording to proactive threat detection with our AI-powered surveillance systems. These smart cameras intelligently distinguish between routine activity and genuine threats, using advanced analytics for perimeter intrusion detection, object classification, and real-time alerts, allowing you to prevent incidents before they happen."
      },
      {
        "title": "Integrated Perimeter Defense",
        "text": "We install a multi-layered, proactive security shield around your most valuable assets. By combining smart cameras, advanced infrared perimeter sensors, and automated deterrents like lights and sirens, we create an intelligent boundary that actively detects, verifies, and responds to intrusion attempts."
      },
      {
        "title": "Automated Drone Surveillance",
        "text": "For large-scale sites, we provide a \"virtual fence\" through programmed, autonomous drone surveillance. These drones can perform automated security patrols, inspect hard-to-reach infrastructure, and provide high-resolution aerial intelligence, offering a level of oversight that is impossible with fixed cameras alone."
      }
    ]
  },

  "industrial-procurement": {
    "key": "industrial-procurement",
    "title": "Industrial Procurement",
    "headline": "Your Global Partner for Critical Industrial Supply.",
    "subHeadline": "We bridge Africa and global supply chains, leveraging our international network and technical expertise to source and deliver high-quality, compliant industrial equipment with reliability and precision.",
    "intro": "In today's complex global market, securing the right equipment at the right time is critical to project success. Horizon Segment’s Industrial Procurement division serves as your strategic sourcing partner. Operating from our hubs in Nigeria and the USA, we manage the entire procurement lifecycle—from global sourcing and quality assurance to logistics and final delivery—ensuring your operations are equipped with reliable, compliant, and cost-effective materials.",
    "capabilities": [
      {
        "title": "Global Sourcing & Supply",
        "text": "We leverage our strategic global network and our US-based hub to act as your single point of contact for sourcing a vast range of industrial equipment. Our team manages the complexities of international procurement, ensuring you receive the right components, from pumps and valves to specialized instrumentation, on time and to specification."
      },
      {
        "title": "Process Safety & O&G Equipment",
        "text": "Our procurement services are backed by deep engineering knowledge, setting us apart from traditional suppliers. We don't just source components; we understand their application, ensuring that every fire suppression system, or piece of drilling equipment we deliver is perfectly suited for its critical function."
      },
      {
        "title": "QHSE Equipment & Tools Supply",
        "text": "We act as your single-source partner for all Quality, Health, Safety, and Environment essentials. We specialize in sourcing a comprehensive range of equipment, from atmospheric monitoring instruments like portable gas detectors and thermal imaging cameras to emergency response gear such as spill control kits and portable eye wash stations."
      },
      {
        "title": "Quality Assurance & Compliance",
        "text": "To mitigate risk in your supply chain, we implement a rigorous quality assurance protocol on all sourced equipment. Our process includes multi-point inspections, documentation verification, and compliance checks against international standards (e.g., ISO, API) to guarantee that every item meets your project's exacting requirements."
      },
      {
        "title": "End-to-End Logistics Management",
        "text": "We provide a seamless, hassle-free delivery experience by managing the entire logistics lifecycle. Our team handles everything from international freight forwarding and customs brokerage to secure, \"last-mile\" logistics, ensuring your critical equipment arrives safely at your project site anywhere in West and Central Africa."
      }
    ]
  }
};
</script>

<!-- Render + deep-link JS -->
<script>
(function(){
  const sidebarNav = document.getElementById('sidebarNav');
  const heroHeadlineEl = document.getElementById('heroHeadline');
  const heroOverviewEl = document.getElementById('heroOverview');
  const heroImageEl = document.getElementById('heroImage');
  const heroLinksEl = document.getElementById('heroLinks');

  const detailEmpty = document.getElementById('detailEmpty');
  const detailContent = document.getElementById('detailContent');
  const detailTitle = document.getElementById('detailTitle');
  const detailSub = document.getElementById('detailSub');
  const detailIntro = document.getElementById('detailIntro');
  const detailCapabilities = document.getElementById('detailCapabilities');
  const detailMore = document.getElementById('detailMore');
  const requestQuoteBtn = document.getElementById('requestQuoteBtn');
  const openHashBtn = document.getElementById('openHashBtn');
  const rawPreview = document.getElementById('rawPreview');
  const rawJson = document.getElementById('rawJson');
  const toggleRaw = document.getElementById('toggleRaw');

  // Build sidebar links from SOLUTIONS (except 'home' optionally)
  function buildSidebar() {
    sidebarNav.innerHTML = '';
    Object.values(SOLUTIONS).forEach(item => {
      if(item.key === 'home') return; // skip home in sidebar
      const a = document.createElement('a');
      a.className = 'nav-link d-flex justify-content-between align-items-start';
      a.href = '#'+item.key;
      a.dataset.key = item.key;
      a.innerHTML = `<div><strong>${item.title}</strong><div class="small text-muted">${item.subHeadline || ''}</div></div><span class="text-muted small">View</span>`;
      a.addEventListener('click', navClickHandler);
      sidebarNav.appendChild(a);
    });
  }

  function navClickHandler(ev){
    ev.preventDefault();
    const key = this.dataset.key;
    showTopic(key);
    // push history
    if(location.hash !== '#'+key) history.pushState({topic:key}, '', '?topic=' + key + '#'+key);
    // mark active
    setActiveSidebar(key);
    // scroll detail into view on small screens
    document.querySelector('#detail')?.scrollIntoView({behavior:'smooth', block:'start'});
  }

  function setActiveSidebar(key){
    [...sidebarNav.querySelectorAll('.nav-link')].forEach(n => n.classList.toggle('active', n.dataset.key === key));
  }

  // Render hero from home JSON
  function renderHero(){
    const h = SOLUTIONS.home;
    if(!h) return;
    heroHeadlineEl.textContent = h.heroHeadline;
    heroOverviewEl.textContent = h.heroOverview;
    if(h.image) heroImageEl.src = h.image;
    // Example deep-links area (you can remove or customize)
    heroLinksEl.innerHTML = `
      <a href="solutions.html?topic=oil-gas" class="btn btn-primary btn-sm me-2">Oil & Gas Services</a>
      <a href="solutions.html?topic=process-safety" class="btn btn-outline-primary btn-sm me-2">Process Safety</a>
      <a href="solutions.html?topic=smart-energy" class="btn btn-outline-primary btn-sm me-2">Smart Energy & Surveillance</a>
      <a href="solutions.html?topic=industrial-procurement" class="btn btn-outline-secondary btn-sm">Industrial Procurement</a>
    `;
  }

  // Show topic by key (populates detail area)
  function showTopic(key){
    const data = SOLUTIONS[key];
    if(!data){
      detailEmpty.classList.remove('d-none');
      detailContent.classList.add('d-none');
      return;
    }

    // populate fields (preserve wording exactly)
    detailTitle.textContent = data.headline || data.title || '';
    detailSub.textContent = data.subHeadline || '';
    detailIntro.textContent = data.intro || '';

    // build capabilities cards
    detailCapabilities.innerHTML = '';
    if(Array.isArray(data.capabilities) && data.capabilities.length){
      data.capabilities.forEach(c => {
        const col = document.createElement('div');
        col.className = 'col-md-6';
        col.innerHTML = `
          <article class="cap-card p-3 bg-white rounded-3 shadow-sm h-100">
            <h6 class="mb-2">${c.title}</h6>
            <p class="small text-muted mb-0">${c.text}</p>
          </article>
        `;
        detailCapabilities.appendChild(col);
      });
    }

    // optionally render extra content (for some pages maybe)
    detailMore.innerHTML = ''; // clear for now — extend as needed

    // request quote link
    // URL building: example go to request-quote with product param; modify to match your app
    requestQuoteBtn.href = 'request-quote.php?product=' + encodeURIComponent(data.title || key);

    // permalink
    openHashBtn.href = 'solutions.html?topic=' + encodeURIComponent(key) + '#' + encodeURIComponent(key);

    // toggle visibility
    detailEmpty.classList.add('d-none');
    detailContent.classList.remove('d-none');

    // mark active in sidebar
    setActiveSidebar(key);

    // set raw preview content (hidden by default)
    rawJson.textContent = JSON.stringify(data, null, 2);

    // ensure focus
    detailTitle.focus?.();
  }

  // Parse query or hash to deep-link
  function getRequestedTopic(){
    const urlParams = new URLSearchParams(window.location.search);
    const q = urlParams.get('topic');
    if(q) return q;
    const hash = location.hash.replace('#','');
    if(hash) return hash;
    return null;
  }

  // Toggle raw JSON preview
  toggleRaw.addEventListener('click', function(){
    rawPreview.classList.toggle('d-none');
    toggleRaw.textContent = rawPreview.classList.contains('d-none') ? 'Show JSON (debug)' : 'Hide JSON';
  });

  // Initialize page
  function init(){
    buildSidebar();
    renderHero();

    // show requested topic if any
    const requested = getRequestedTopic();
    if(requested && SOLUTIONS[requested]){
      // show the requested one
      showTopic(requested);
      // update history to include query string and hash if not present
      if(location.search.indexOf('topic=') === -1) history.replaceState({}, '', '?topic=' + requested + '#' + requested);
    } else {
      // default: show home hero with no details
      detailEmpty.classList.remove('d-none');
      detailContent.classList.add('d-none');
    }

    // If user navigates browser back/forward, support popstate
    window.addEventListener('popstate', function(){
      const t = getRequestedTopic();
      if(t && SOLUTIONS[t]) showTopic(t);
      else { detailEmpty.classList.remove('d-none'); detailContent.classList.add('d-none'); }
    });

    // If hash changes (links), show related topic
    window.addEventListener('hashchange', function(){
      const t = location.hash.replace('#','');
      if(t && SOLUTIONS[t]) {
        showTopic(t);
        if(location.search.indexOf('topic=') === -1) history.replaceState({}, '', '?topic=' + t + '#' + t);
      }
    });
  }

  // Kick off
  init();

})();
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
