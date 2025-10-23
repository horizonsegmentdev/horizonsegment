<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Flagship Project Case Studies — Horizon Segment</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --brand-blue: #0b3d91;
      --accent-red: #e2001a;
    }

    body { font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background:#fafafa; color:#111; }

    /* Layout */
    .projects-wrap { padding: 40px 0; }
    .project-list { max-height: 72vh; overflow:auto; scroll-behavior:smooth; }
    .project-card { cursor: pointer; transition: transform .14s ease, box-shadow .14s ease; }
    .project-card:hover, .project-card:focus { transform: translateY(-6px); box-shadow: 0 14px 28px rgba(11,61,145,0.06); }
    .project-card.active { border-left: 4px solid var(--accent-red); background:#fff; }

    .detail-panel { min-height: 60vh; background:#fff; border-radius: .5rem; box-shadow: 0 8px 24px rgba(11,61,145,0.04); padding: 22px; }
    .detail-hero { height: 260px; object-fit:cover; width:100%; border-radius:.5rem; background:#e9ecef; }
    .detail-section + .detail-section { margin-top: 1.1rem; }

    /* responsive */
    @media (max-width: 991.98px) {
      .project-list { max-height: none; }
      .detail-hero { height:160px; }
    }

    /* small UI niceties */
    .meta-pill { font-size: .875rem; padding: .35rem .65rem; border-radius: 999px; background: rgba(11,61,145,0.06); color: var(--brand-blue); display:inline-block; }
    .btn-quiet { background: transparent; border: 1px solid #e9ecef; color: #333; }
    pre.case-raw { background:#0f1724; color:#e6eef6; padding: .75rem; border-radius: .4rem; overflow:auto; font-size:.85rem; }

    /* focus outline for keyboard users */
    .project-card:focus { outline: 3px solid rgba(14,165,233,0.12); outline-offset: 2px; }

  </style>
</head>
<body>

  <main class="projects-wrap">
    <div class="container">
      <div class="row g-4">

        <!-- Left: Project list -->
        <div class="col-12 col-lg-4">
          <div class="mb-4">
            <h2 class="h4 fw-bold">Flagship Project Case Studies</h2>
            <p class="text-muted mb-0">Click any project to view the full case study (populates from JSON).</p>
          </div>

          <div id="projectList" class="list-group project-list" role="list">
            <!-- JS will populate project cards here -->
          </div>

          <div class="mt-3 d-flex gap-2">
            <button id="downloadCurrentJson" class="btn btn-sm btn-outline-primary" disabled>Download case JSON</button>
            <button id="viewRawJson" class="btn btn-sm btn-quiet" type="button">View JSON (raw)</button>
          </div>
        </div>

        <!-- Right: Detail panel -->
        <div class="col-12 col-lg-8">
          <div id="detailPanel" class="detail-panel">
            <div id="detailEmpty" class="text-center text-muted py-5">
              <p class="mb-1">No project selected.</p>
              <p class="small mb-0">Select a case from the list to view full details here.</p>
            </div>

            <div id="detailContent" class="d-none">
              <div class="row g-3">
                <div class="col-12">
                  <img id="detailImage" src="assets/images/project-placeholder.jpg" alt="Project visual" class="detail-hero mb-3">
                </div>
                <div class="col-12">
                  <h3 id="detailTitle" class="fw-bold mb-1"></h3>
                  <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span id="detailClient" class="meta-pill"></span>
                    <small id="detailLocation" class="text-muted"> </small>
                    <small id="detailServices" class="text-muted ms-auto"></small>
                  </div>
                </div>

                <div class="col-12 detail-section">
                  <h6 class="mb-2">The Challenge</h6>
                  <p id="detailChallenge" class="small text-muted"></p>
                </div>

                <div class="col-12 detail-section">
                  <h6 class="mb-2">The Horizon Segment Solution</h6>
                  <p id="detailSolution" class="small text-muted"></p>
                </div>

                <div class="col-12 detail-section">
                  <h6 class="mb-2">The Outcome &amp; Value</h6>
                  <p id="detailOutcome" class="small text-muted"></p>
                </div>

                <div class="col-12 d-flex gap-2 mt-3">
                  <a id="openHashLink" class="btn btn-primary btn-sm" href="#" target="_self">Open as page link</a>
                  <button id="printCase" class="btn btn-outline-secondary btn-sm">Print</button>
                  <button id="showRaw" class="btn btn-outline-secondary btn-sm">Raw JSON</button>
                </div>
              </div>
            </div>

            <!-- raw JSON modal / area -->
            <div id="rawModal" class="d-none mt-3">
              <h6 class="mt-2">Raw JSON</h6>
              <pre id="rawJsonPre" class="case-raw"></pre>
            </div>

          </div>
        </div>

      </div>
    </div>
  </main>

  <!-- CASE STUDIES JSON (word-for-word) -->
  <script>
    const CASE_STUDIES = {
      "case-1": {
        "id": "case-1",
        "title": "Case Study: Turnkey Process Safety System for Asharami Synergy",
        "client": "Asharami Synergy (A Sahara Group Company)",
        "location": "Calabar Depot, Nigeria",
        "services": "Process Safety Solutions, Turnkey Project Management",
        "challenge": "Asharami Synergy, a leading player in the downstream sector, operates a critical fuel depot in Calabar. They required a comprehensive upgrade to their gas detection infrastructure to mitigate the inherent risks of storing and handling flammable products, enhance the safety of their personnel, and ensure 100% compliance with rigorous industry safety standards.",
        "solution": "We were engaged to deliver a complete, end-to-end process safety solution as outlined in the Statement of Work. The project began with a detailed site assessment and hazard analysis, which informed our final engineering design, including precise equipment placement and wiring diagrams. We then managed the full procurement and installation of an integrated system, which included six advanced HS-BH6A Fixed Multi-Gas Detectors and two central 8-Port LCD Display Control Panels , ensuring total coverage of all designated plant areas. The project concluded with full system commissioning, calibration, performance testing , and comprehensive, hands-on operational and maintenance training for the client's on-site team.",
        "outcome": "The system was successfully commissioned on August 15, 2025, providing Asharami Synergy with a state-of-the-art, automated safety shield that offers immediate, reliable alerts. The new system significantly enhances the protection of their personnel and multi-million dollar assets. The project was delivered on schedule and formally signed off, with the client confirming complete satisfaction with the quality and professionalism of our work.",
        "image": "../assets/images/asharami-project.png"
      },

      "case-2": {
        "id": "case-2",
        "title": "Case Study: Integrated Safety & Control System for Tecno Power Solutions",
        "client": "Techno Power Solutions",
        "location": "Mowe Plant, Nigeria",
        "services": "Process Safety Solutions, System Integration",
        "challenge": "The Tecno Power Solutions industrial plant in Mowe required a robust safety system to protect its personnel and high-value power generation assets. The primary objective was to improve early gas leak detection capabilities and integrate a reliable alert system to ensure immediate response in case of an emergency.",
        "solution": "Horizon Segment delivered a fully integrated and automated safety system. Following a detailed site assessment, our engineers designed a solution that included the supply and installation of five HS-BH6A Fixed Multi-Gas Detectors strategically placed in high-risk zones. These detectors were networked to three Digital Control Panels and three high-decibel Alarm Panel Systems with Sounders, creating a centralized monitoring and alert hub. We managed all aspects of the project, from procurement and cabling to final system commissioning, calibration , and providing hands-on training for plant personnel.",
        "outcome": "Successfully commissioned on August 9, 2025, the new system provides an automated, reliable safety net for the entire facility. The integrated alarm system ensures immediate notification, allowing for rapid response to mitigate any potential incidents. The client formally signed off on the project, acknowledging that all contractual obligations were met to the highest quality standards, enhancing the overall safety and compliance of their Mowe plant.",
        "image": "../assets/images/tecno.png"
      },

      "case-3": {
        "id": "case-3",
        "title": "Case Study: Site-Wide Process Safety Upgrade for Crown Flour Mill",
        "client": "Crown Flour Mill (A Division of Olam Agri)",
        "location": "Tincan Island, Apapa, Lagos",
        "services": "Process Safety Solutions, Industrial Procurement",
        "challenge": "As a major industrial food production facility, Crown Flour Mill's operations present diverse safety challenges across multiple zones, including the Generator House, Boiler Room, Gas Station, and Chiller Rooftops. The client required a comprehensive, multi-layered safety solution to monitor for a variety of gas hazards—from flammable gases to refrigerant leaks—and centralize these warnings for an efficient response.",
        "solution": "We engineered and supplied the equipment for a large-scale, multi-zone process safety upgrade with a total value of over NGN 39 million. The solution was designed for total site coverage, featuring a network of fixed gas detectors (HS-BH60 and HS-DX401) and specialized refrigerant gas detectors (HS-KG60). All fixed sensors were integrated into three central RS485 8-port Digital Gas Control Panels located in the control rooms, creating a unified command center for site safety. The package also included HS-90A portable detectors for confined space entry and other specialized HSE tools like a HS-VB13A Portable Vibrometer and a HS-NM075 Decibel Meter to equip their on-site teams.",
        "outcome": "Upon installation, Crown Flour Mill is now equipped with one of the most advanced, integrated safety monitoring systems in the industry. The centralized system provides a holistic view of the entire facility's safety status, allowing for faster, more effective emergency response. This comprehensive upgrade significantly mitigates operational risk, protects personnel and critical assets, and ensures the operational continuity of a key player in the food supply chain.",
        "image": "../assets/images/olam-agri.png"
      },

      "case-4": {
        "id": "case-4",
        "title": "Case Study: Advanced Water Quality Analysis for Godirra Chemicals",
        "client": "Godirra Chemicals Ltd.",
        "location": "Nigeria",
        "services": "Environmental Monitoring, Industrial Procurement",
        "challenge": "For a specialty chemical company like Godirra Chemicals, precise quality control is non-negotiable. The client required a reliable and efficient method for testing process water, both in their laboratory and in the field, to ensure product consistency and meet strict regulatory standards. They needed a solution that could provide immediate, accurate, multi-parameter analysis.",
        "solution": "We designed and supplied a complete water analysis solution centered around advanced portable water analyzers. These powerful devices were configured to test for over 21 different chemical elements and quality parameters. This empowered Godirra's field technicians and lab chemists to move beyond slow, traditional testing methods and gain real-time insights into their process water quality at any stage of production.",
        "outcome": "Godirra Chemicals significantly enhanced its quality control capabilities. The ability to perform real-time analysis in the lab and the field allows for immediate decision-making, leading to improved product consistency and a reduction in waste from out-of-spec batches. Furthermore, the system provides a robust and easily accessible data trail, simplifying regulatory reporting and demonstrating the company's commitment to quality and compliance.",
        "image": "../assets/images/case-godirra.jpg"
      },

      "case-5": {
        "id": "case-5",
        "title": "Case Study: Smart Energy & Security for Beachland Hospitality Group",
        "client": "Beachland Hospitality Group",
        "location": "Lagos, Nigeria",
        "services": "Smart Energy & Surveillance Solutions",
        "challenge": "As a provider of premium hospitality services, Beachland faced two critical operational hurdles. Firstly, the unreliable power grid and high cost of diesel generation were impacting the guest experience and driving up operational expenses. Secondly, they needed a modern, proactive security solution to ensure the safety of their guests and protect their valuable property without being intrusive.",
        "solution": "We engineered a fully integrated smart solution tailored to the demanding needs of the luxury hospitality sector. For energy, we deployed an intelligent hybrid power system combining high-efficiency solar panels, a smart inverter with remote monitoring capabilities, and a battery storage system. For security, we installed a state-of-the-art, AI-powered surveillance system featuring discreet smart cameras and advanced perimeter sensors, all controllable from a central interface.",
        "outcome": "Beachland Hospitality achieved true energy independence, guaranteeing a seamless, uninterrupted power supply for a premium guest experience while significantly reducing their monthly energy expenditure. The new smart security system provides proactive, intelligent threat detection, elevating guest safety and asset protection to a world-class standard. This dual investment not only enhanced the brand's reputation but also delivered a strong and immediate return on investment.",
        "image": "assets/images/case-beachland.jpg"
      },

      "case-6": {
        "id": "case-6",
        "title": "Case Study: Central Africa HWO Campaign for ENI & SNPC",
        "client": "ENI Congo & Société Nationale des Pétroles du Congo (SNPC)",
        "location": "Pointe Noire, Congo Brazzaville",
        "services": "Oil & Gas Support Services",
        "challenge": "To maximize production from key assets in Pointe Noir, Congo Brazzaville, both ENI, a global energy supermajor, and SNPC, the national oil company, required expert well intervention and workover services that met the most stringent international safety and operational standards.",
        "solution": "We executed a strategic campaign, providing critical Hydraulic Workover (HWO) services for both entities. For ENI Congo, we formed a powerful partnership with TeconOil to deliver a seamless, integrated service package. For SNPC, we collaborated directly with global industry leader Halliburton, combining our agile regional expertise with their world-class technology to execute complex workover operations flawlessly.",
        "outcome": "The campaign was a major success, resulting in enhanced well integrity and optimized production for both an IOC and an NOC. This dual achievement firmly established Horizon Segment as a premier HWO service provider in Central Africa, demonstrating our unique capability to partner effectively with both local champions and global industry giants to deliver exceptional results.",
        "image": "../assets/images/ceo-and-hwo.png"
      }
    };
  </script>

  <!-- Main JS: rendering + interactivity -->
  <script>
    (function(){
      const projectListEl = document.getElementById('projectList');
      const detailPanel = document.getElementById('detailPanel');
      const detailContent = document.getElementById('detailContent');
      const detailEmpty = document.getElementById('detailEmpty');
      const rawJsonPre = document.getElementById('rawJsonPre');
      const rawModal = document.getElementById('rawModal');
      const downloadBtn = document.getElementById('downloadCurrentJson');
      const viewRawBtn = document.getElementById('viewRawJson');

      // Utility: create element with classes
      function el(tag, cls){ const e=document.createElement(tag); if(cls) e.className=cls; return e; }

      // Render list of projects
      function renderList() {
        projectListEl.innerHTML = '';
        Object.values(CASE_STUDIES).forEach(cs => {
          const a = el('button', 'list-group-item list-group-item-action project-card mb-2');
          a.type = 'button';
          a.setAttribute('data-id', cs.id);
          a.innerHTML = `
            <div class="d-flex align-items-start gap-3">
              <img src="${cs.image || 'assets/images/project-placeholder.jpg'}" alt="${escapeHtml(cs.title)}" class="flex-shrink-0 rounded" style="width:78px; height:64px; object-fit:cover;">
              <div class="flex-grow-1 text-start">
                <div class="fw-semibold">${escapeHtml(cs.title)}</div>
                <div class="text-muted small">${escapeHtml(cs.client)} • ${escapeHtml(cs.location)}</div>
              </div>
            </div>
          `;
          a.addEventListener('click', onSelectCase);
          a.addEventListener('keydown', (ev) => { if(ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); a.click(); }});
          projectListEl.appendChild(a);
        });
      }

      function escapeHtml(str){
        if(str === undefined || str === null) return '';
        return String(str)
          .replaceAll('&','&amp;')
          .replaceAll('<','&lt;')
          .replaceAll('>','&gt;')
          .replaceAll('"','&quot;');
      }

      // Select handler
      function onSelectCase(e){
        const id = e.currentTarget.getAttribute('data-id');
        selectCaseById(id);
        // update active state
        [...projectListEl.children].forEach(btn => btn.classList.remove('active'));
        e.currentTarget.classList.add('active');
      }

      // select by id and populate detail panel
      function selectCaseById(id, pushHistory = true) {
        const cs = CASE_STUDIES[id];
        if(!cs) return;

        // populate
        document.getElementById('detailImage').src = cs.image || 'assets/images/project-placeholder.jpg';
        document.getElementById('detailImage').alt = cs.title;
        document.getElementById('detailTitle').textContent = cs.title;
        document.getElementById('detailClient').textContent = cs.client;
        document.getElementById('detailLocation').textContent = cs.location;
        document.getElementById('detailServices').textContent = cs.services;
        document.getElementById('detailChallenge').textContent = cs.challenge;
        document.getElementById('detailSolution').textContent = cs.solution;
        document.getElementById('detailOutcome').textContent = cs.outcome;

        // show panel
        detailEmpty.classList.add('d-none');
        detailContent.classList.remove('d-none');
        rawModal.classList.add('d-none');
        rawJsonPre.textContent = '';

        // update "open as page link"
        const openLink = document.getElementById('openHashLink');
        openLink.href = '#' + cs.id;
        openLink.textContent = 'Open as page link';

        // enable download button and set current
        downloadBtn.disabled = false;
        downloadBtn.dataset.id = id;

        // update raw JSON
        viewRawBtn.disabled = false;

        // update URL hash (optional)
        if(pushHistory) {
          if(location.hash !== '#' + id) history.pushState({case:id}, '', '#' + id);
        }
      }

      // On load: render list, check hash
      document.addEventListener('DOMContentLoaded', function(){
        renderList();

        // deep link via hash
        const hash = location.hash.replace('#','');
        if(hash && CASE_STUDIES[hash]) {
          // find button and set active
          const btn = projectListEl.querySelector(`[data-id="${hash}"]`);
          if(btn) btn.classList.add('active');
          selectCaseById(hash, false);
          // scroll into view on left
          setTimeout(()=> { projectListEl.querySelector(`[data-id="${hash}"]`)?.scrollIntoView({block: 'center', behavior: 'smooth'}); }, 80);
        }
      });

      // Show raw JSON area toggle
      viewRawBtn.addEventListener('click', () => {
        if(rawModal.classList.contains('d-none')){
          rawModal.classList.remove('d-none');
          rawJsonPre.textContent = JSON.stringify(CASE_STUDIES, null, 2);
          viewRawBtn.textContent = 'Hide JSON';
        } else {
          rawModal.classList.add('d-none');
          rawJsonPre.textContent = '';
          viewRawBtn.textContent = 'View JSON (raw)';
        }
      });

      // Show raw for current case
      document.getElementById('showRaw').addEventListener('click', () => {
        const id = downloadBtn.dataset.id;
        if(!id) return;
        rawModal.classList.remove('d-none');
        rawJsonPre.textContent = JSON.stringify(CASE_STUDIES[id], null, 2);
        // scroll detail to raw
        rawModal.scrollIntoView({behavior:'smooth', block:'nearest'});
      });

      // download currently displayed case as JSON file
      downloadBtn.addEventListener('click', () => {
        const id = downloadBtn.dataset.id;
        if(!id) return;
        const blob = new Blob([JSON.stringify(CASE_STUDIES[id], null, 2)], {type:'application/json'});
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `${id}.json`;
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
      });

      // print handler
      document.getElementById('printCase').addEventListener('click', () => {
        const id = downloadBtn.dataset.id;
        if(!id) return;
        const cs = CASE_STUDIES[id];
        const popup = window.open('', '_blank', 'width=900,height=700');
        popup.document.write('<html><head><title>' + escapeHtml(cs.title) + '</title>');
        popup.document.write('<meta name="viewport" content="width=device-width,initial-scale=1">');
        popup.document.write('<style>body{font-family:Arial,Helvetica,sans-serif;padding:20px;color:#111} img{max-width:100%;height:auto} h1{font-size:20px}</style>');
        popup.document.write('</head><body>');
        popup.document.write('<h1>' + escapeHtml(cs.title) + '</h1>');
        popup.document.write('<p><strong>Client:</strong> ' + escapeHtml(cs.client) + '</p>');
        popup.document.write('<p><strong>Location:</strong> ' + escapeHtml(cs.location) + '</p>');
        popup.document.write('<h3>The Challenge</h3><p>' + escapeHtml(cs.challenge) + '</p>');
        popup.document.write('<h3>The Horizon Segment Solution</h3><p>' + escapeHtml(cs.solution) + '</p>');
        popup.document.write('<h3>The Outcome & Value</h3><p>' + escapeHtml(cs.outcome) + '</p>');
        popup.document.write('</body></html>');
        popup.document.close();
        popup.focus();
        setTimeout(()=> popup.print(), 400);
      });

      // Handle browser navigation (back/forward) for hash
      window.addEventListener('popstate', () => {
        const id = location.hash.replace('#','');
        if(id && CASE_STUDIES[id]) {
          // set active in list
          [...projectListEl.children].forEach(btn => btn.classList.toggle('active', btn.getAttribute('data-id') === id));
          selectCaseById(id, false);
        } else {
          // no hash: clear selection
          detailEmpty.classList.remove('d-none');
          detailContent.classList.add('d-none');
          downloadBtn.disabled = true;
        }
      });

    })();
  </script>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
