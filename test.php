<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Horizon Segment — Product Specification Sheets (Modal)</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Source+Sans+3:wght@400;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --horizon-blue: #22338B;
      --segment-red: #F12F20;
      --light-gray: #F4F6F8;
    }

    body {
      font-family: 'Source Sans 3', sans-serif;
      color: #212529;
      background-color: #ffffff;
    }

    /* Section header */
    #resources .h3 { color: var(--horizon-blue); }

    /* Spec sheet styles (copied / matched to your design) */
    .spec-sheet-container {
        background-color: white;
        padding: 2.0rem;
        margin: 2rem auto;
        border-radius: 8px;
        box-shadow: 0 6px 18px rgba(17,24,39,0.06);
        max-width: 900px;
        border: 1px solid #e9eef6;
        display: none; /* keep original templates hidden on page */
    }
    .spec-sheet-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 3px solid var(--horizon-blue);
        padding-bottom: 1rem;
        margin-bottom: 1.25rem;
        gap: 1rem;
    }
    .spec-sheet-header img { height:44px; }
    .spec-sheet-title h2 { color: var(--horizon-blue); font-size:1rem; font-weight:700; margin:0 0 .25rem 0; }
    .spec-sheet-title h3 { color: #212529; font-size:1.5rem; font-weight:700; margin:0; }

    .spec-sheet-container h5 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 1.05rem;
        color: var(--horizon-blue);
        margin-top: 1.5rem;
        margin-bottom: .75rem;
        padding-bottom: .5rem;
        border-bottom: 1px solid #eef3fa;
    }

    .spec-sheet-container table { width:100%; border-collapse:collapse; margin-top:.75rem; font-size: .95rem; }
    .spec-sheet-container th, .spec-sheet-container td {
        border: 1px solid #eef3fa; padding:.65rem; text-align:left; vertical-align: top;
    }
    .spec-sheet-container th { background: var(--light-gray); font-weight:600; width:35%; }
    .download-btn {
        background-color: var(--segment-red); color: #fff;
        font-family: 'Montserrat', sans-serif; font-weight:600; text-transform:uppercase;
        padding:10px 18px; border-radius:8px; border:none; cursor:pointer;
    }
    .download-btn:hover { background-color: #f24537; }

    /* Modal overrides so modal looks like your spec sheet */
    .modal-body .spec-sheet-container { display:block; margin:0; box-shadow:none; border:none; padding:1rem 0 0 0; max-width:100%; }
    .modal-xl .modal-dialog { max-width:1100px; }

    /* Print: show only .spec-sheet-print-target */
    @media print {
      body.print-only * { display:none !important; }
      .spec-sheet-print-target { display:block !important; position:static !important; width:100% !important; box-shadow:none !important; margin:0 !important; padding:1cm !important; }
    }

    /* small helper to keep select and placeholder tidy */
    #spec-sheet-display-area .card { min-height: 80px; }
  </style>
</head>
<body>

  <!-- ===== Product Specification Selector & Display (Bootstrap) ===== -->
  <section id="resources" class="py-5 bg-white">
    <div class="container">
      <div class="text-center mx-auto" style="max-width: 900px;">
        <h2 class="h3 fw-bold mb-2" style="font-size:2rem; color:var(--horizon-blue)">Product Specification Sheets</h2>
        <p class="text-muted mb-4">Select a product from the dropdown to view its technical datasheet. You can download a PDF (if available) or print the displayed sheet.</p>
      </div>

      <div class="row justify-content-center">
        <div class="col-12 col-md-8">
          <label for="product-select" class="form-label">Select a Product</label>
          <select id="product-select" class="form-select">
            <option value="">-- Please choose a product --</option>
            <option value="hs-bh4a-spec">HS-BH4A Portable Multi-Gas Detector</option>
            <option value="bh-50-spec">BH-50 Digital Gas Control Panel</option>
            <option value="hs-dx401-spec">HS-DX401 Fixed Gas Detector</option>
            <option value="bh-90a-spec">BH-90A Portable Gas Detector</option>
            <option value="k40-spec">K40 Portable Multi-Gas Detector</option>
            <option value="k-600m-spec">K-600M 6-in-1 Multi-Gas Detector</option>
            <option value="hs-bh-4s-spec">HS-BH-4S Portable Multi-Gas Detector</option>
            <option value="four-channel-panel-spec">Four Channels Gas Control Panel</option>
            <option value="hp-882a-spec">HP-882A Digital Noise Meter</option>
            <option value="water-analyzer-spec">Handheld Multi-Parameter Water Analyzer</option>
          </select>
        </div>
      </div>

      <div id="spec-sheet-display-area" class="mt-4">
        <!-- Spec sheet card will be injected here (placeholder) -->
        <div id="spec-placeholder" class="card border-0 shadow-sm p-4 text-center text-muted">
          <div class="card-body">
            <p class="mb-0">No product selected. Choose a product from the dropdown to view its specification sheet.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Bootstrap Modal to host cloned spec sheet -->
  <div class="modal fade" id="specModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 id="specModalTitle" class="modal-title fw-bold" style="color:var(--horizon-blue)"></h5>
          <button type="button" class="btn btn-sm btn-outline-secondary me-2" id="modalPrintBtn">Print</button>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- cloned sheet will be injected here -->
          <div id="specModalBody" class="py-2"></div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <a id="specModalDownload" class="btn download-btn" href="#" target="_blank">Download / Print</a>
        </div>
      </div>
    </div>
  </div>

  <!-- ===========================
       SPEC SHEET TEMPLATES (hidden on page; cloned into modal)
       =========================== -->
  <!-- (All spec sheets copied exactly from your content, but kept hidden) -->
  <div id="spec-templates" aria-hidden="true">
    <!-- HS-BH4A Spec Sheet -->
    <div id="hs-bh4a-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Portable Multi-Gas Detector (HS-BH4A)</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>Portable Multi-Gas Detector</td></tr>
          <tr><th>Application</th><td>Used in areas where explosion-proof is required or toxic gas leaks, such as underground channels or mining.</td></tr>
          <tr><th>Gases Detected</th><td>Combustible gas, O₂, and two other types of toxic gases.</td></tr>
          <tr><th>Sampling Method</th><td>Natural diffusion</td></tr>
          <tr><th>Operating Principle</th><td>Electrochemical and Catalytic sensor</td></tr>
      </table>
      <h5>2. Detected Gases & Ranges</h5>
      <table>
          <thead><tr><th>Gas</th><th>Range</th><th>Low Alarm</th><th>High Alarm</th><th>Resolution</th></tr></thead>
          <tbody>
              <tr><td>CH₄</td><td>0~100%LEL</td><td>20%LEL</td><td>50%LEL</td><td>1%LEL</td></tr>
              <tr><td>H₂S</td><td>0~100ppm</td><td>10ppm</td><td>35ppm</td><td>1ppm</td></tr>
              <tr><td>CO</td><td>0~1000ppm</td><td>50ppm</td><td>150ppm</td><td>1ppm</td></tr>
              <tr><td>O₂</td><td>0~30%vol</td><td>19.5%vol</td><td>23.5%vol</td><td>0.1%vol</td></tr>
          </tbody>
      </table>
      <h5>3. Performance Specifications</h5>
      <table>
          <tr><th>Accuracy</th><td>≤±5% F.S.</td></tr>
          <tr><th>Response Time</th><td>≤30s</td></tr>
          <tr><th>Sensor Life</th><td>2 years</td></tr>
      </table>
      <h5>4. Alarm & Indication</h5>
      <table>
          <tr><th>Display</th><td>Large LCD (intuitionistic, abundant, clear).</td></tr>
          <tr><th>Indication Methods</th><td>LCD displays real-time and system status. LED, audio, and vibration alert for gas leakage, fault, and low voltage.</td></tr>
      </table>
      <h5>5. Environmental & Physical Specifications</h5>
      <table>
          <tr><th>Working Environment</th><td>-20℃~50℃, &lt;95%RH (no dew)</td></tr>
          <tr><th>Protection Grade</th><td>IP65</td></tr>
          <tr><th>Explosion-proof Grade</th><td>ExialICT3</td></tr>
          <tr><th>Construction</th><td>High strength engineering plastics and compound anti-slippery rubber.</td></tr>
          <tr><th>Dimensions</th><td>130mm x 67mm x 30mm (L x W x H)</td></tr>
          <tr><th>Weight</th><td>Approx. 400g (with battery)</td></tr>
      </table>
      <h5>6. Power</h5>
      <table>
          <tr><th>Power Source</th><td>DC3.7V Li-on battery, 2000mAh</td></tr>
          <tr><th>Working Time</th><td>≥ 8h continuously (without alarming)</td></tr>
          <tr><th>Charging Time</th><td>6h~8h</td></tr>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

    <!-- BH-50 -->
    <div id="bh-50-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Digital Gas Control Panel (BH-50)</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>Multipoint controller system for detecting gas concentration in the air.</td></tr>
          <tr><th>Application</th><td>Manages different gas detectors, levels, and units. Can start ventilation fans or other equipment.</td></tr>
          <tr><th>Installation Method</th><td>Wall-mounted</td></tr>
          <tr><th>Working Method</th><td>Continuous work</td></tr>
      </table>
      <h5>2. System Capacity & Inputs</h5>
      <table>
          <tr><th>Modbus Detectors</th><td>1 RS-485 signal, capacity of 48pcs digital detectors.</td></tr>
          <tr><th>Analog Detectors</th><td>8, 16, or 32 simulate channels for 4-20mA detectors.</td></tr>
          <tr><th>Total Capacity</th><td>Maximum 80 detectors (Simulate channel and digital channel together).</td></tr>
          <tr><th>Compatible Detector</th><td>BH-60</td></tr>
      </table>
      <h5>3. Performance Specifications</h5>
      <table>
          <tr><th>Response Time</th><td>&lt;10s</td></tr>
          <tr><th>Connection Distance</th><td>≤1000m</td></tr>
          <tr><th>Required Cable</th><td>≥ RVVP 4x2.5 mm² or 3-line, ≥1.5 mm²</td></tr>
      </table>
      <h5>4. Alarm & Indication</h5>
      <table>
          <tr><th>Display</th><td>Large LCD touch screen.</td></tr>
          <tr><th>Indication Methods</th><td>LCD displays real-time data and system state. Visual and audio indication for alarm and fault.</td></tr>
      </table>
      <h5>5. Outputs</h5>
      <table>
          <tr><th>Relay Output</th><td>2 passive relay contact outputs.</td></tr>
          <tr><th>Contact Consumption</th><td>Passive contact max consumption ≤2KW.</td></tr>
      </table>
      <h5>6. Environmental & Physical Specifications</h5>
      <table>
          <tr><th>Working Temperature</th><td>-10°C - 50°C</td></tr>
          <tr><th>Working Humidity</th><td>&lt;95%RH</td></tr>
          <tr><th>Overall Size</th><td>230mm x 380mm x 100mm</td></tr>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

    <!-- HS-DX401 -->
    <div id="hs-dx401-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Fixed Gas Detector (HS-DX401)</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>Fixed Multi-gas Detector</td></tr>
          <tr><th>Gases Detected</th><td>Methane, oxygen, carbon monoxide, and hydrogen sulfide</td></tr>
          <tr><th>Detection Method</th><td>Diffusion</td></tr>
          <tr><th>Sensor Support</th><td>Electrochemical, catalytic, semiconductor, PID, and infrared</td></tr>
          <tr><th>Installation</th><td>Wall-mounted, pipe-mounted (thread size: G1/2)</td></tr>
      </table>
      <h5>2. Detected Gases & Ranges</h5>
      <table>
          <thead><tr><th>Gas</th><th>Range</th><th>Low Alarm</th><th>High Alarm</th><th>Resolution</th></tr></thead>
          <tbody>
              <tr><td>CH₄</td><td>(0-100)%LEL</td><td>20%LEL</td><td>50%LEL</td><td>1%LEL</td></tr>
              <tr><td>O₂</td><td>(0-30)%VOL</td><td>19.5%VOL</td><td>23.5%VOL</td><td>0.1%VOL</td></tr>
              <tr><td>CO</td><td>(0-1000) µmol/mol</td><td>50 µmol/mol</td><td>150 µmol/mol</td><td>1 µmol/mol</td></tr>
              <tr><td>H₂S</td><td>(0-100) µmol/mol</td><td>10 µmol/mol</td><td>35 µmol/mol</td><td>1 µmol/mol</td></tr>
          </tbody>
      </table>
      <h5>3. Performance Specifications</h5>
      <table>
          <tr><th>Response Time (T90)</th><td>≤60 seconds</td></tr>
          <tr><th>Sensor Life</th><td>2 YEARS</td></tr>
          <tr><th>Repeatability</th><td>≤±2%</td></tr>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

    <!-- BH-90A -->
    <div id="bh-90a-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Portable Gas Detector (BH-90A)</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>Economical single gas detector</td></tr>
          <tr><th>Application</th><td>Explosion proof, toxic gas leak rescue, underground pipe, mine, metallurgy, chemical, tunnel, etc.</td></tr>
          <tr><th>Sensor Support</th><td>Can support more than 30 types of sensors</td></tr>
      </table>
      <h5>2. Detected Gases & Ranges (Default)</h5>
      <table>
          <thead><tr><th>Gas</th><th>Range</th><th>Resolution</th></tr></thead>
          <tbody>
              <tr><td>Ex (Combustible)</td><td>0-100%LEL</td><td>1%LEL</td></tr>
              <tr><td>O₂ (Oxygen)</td><td>0-30%VOL</td><td>0.1%VOL</td></tr>
              <tr><td>H₂S (Hydrogen Sulfide)</td><td>0-100PPM</td><td>1PPM</td></tr>
              <tr><td>CO (Carbon Monoxide)</td><td>0-1000PPM</td><td>1PPM</td></tr>
          </tbody>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

    <!-- K40 -->
    <div id="k40-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Portable Multi-Gas Detector (K40)</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>Portable multi-gas detector</td></tr>
          <tr><th>Application</th><td>Oil, chemical, environmental protection, metallurgy, refining, gas transmission, agriculture, etc.</td></tr>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

    <!-- K-600M -->
    <div id="k-600m-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Portable 6-in-1 Multi-Gas Detector (K-600M)</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>Portable 6 in 1 multi-gas detector with built-in pump</td></tr>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

    <!-- HS-BH-4S -->
    <div id="hs-bh-4s-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Portable Multi-Gas Detector (HS-BH-4S)</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>Portable Multi-Gas Detector</td></tr>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

    <!-- Four Channel Panel -->
    <div id="four-channel-panel-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Four Channels Gas Control Panel</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>One-channel / two-channels / four-channels gas control panel</td></tr>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

    <!-- HP-882A -->
    <div id="hp-882a-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Digital Noise Meter (HoldPeak HP-882A)</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>Digital Noise Meter</td></tr>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

    <!-- Water Analyzer -->
    <div id="water-analyzer-spec" class="spec-sheet-container">
      <div class="spec-sheet-header">
        <div class="spec-sheet-title">
           <h2>Product Specification Sheet</h2>
           <h3>Handheld Multi-Parameter Water Analyzer</h3>
        </div>
         <img src="https://i.ibb.co/N22xdF2/HORIZON-LOGO.png" alt="Horizon Segment LLC Logo">
      </div>
      <h5>1. General Description</h5>
      <table>
          <tr><th>Product Type</th><td>Handheld multi-parameter measuring instrument</td></tr>
      </table>
      <div class="text-end mt-3 no-print">
          <button class="download-btn">Download as PDF</button>
      </div>
    </div>

  </div>
  <!-- END templates -->

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    (function(){
      const select = document.getElementById('product-select');
      const modalEl = document.getElementById('specModal');
      const modalBody = document.getElementById('specModalBody');
      const modalTitle = document.getElementById('specModalTitle');
      const modalDownload = document.getElementById('specModalDownload');
      const modalPrintBtn = document.getElementById('modalPrintBtn');

      if(!select || !modalEl || !modalBody) return console.error('Missing elements for spec modal.');

      const bsModal = new bootstrap.Modal(modalEl, { keyboard: true });

      function openSpecById(id){
        if(!id) return;
        const original = document.getElementById(id);
        if(!original){
          alert('Specification not found for: ' + id);
          return;
        }

        // Clone the node so original remains hidden
        const clone = original.cloneNode(true);

        // Remove id to avoid duplicate IDs
        clone.removeAttribute('id');

        // Ensure visible in modal
        clone.style.display = 'block';

        // Re-wire internal download buttons to print the modal's sheet
        clone.querySelectorAll('.download-btn').forEach(btn => {
          btn.addEventListener('click', function(e){
            e.preventDefault();
            printModalSpecSheet();
          });
        });

        // Place clone into modal
        modalBody.innerHTML = '';
        modalBody.appendChild(clone);

        // set modal title from h3
        const h3 = clone.querySelector('.spec-sheet-title h3') || clone.querySelector('h3');
        modalTitle.textContent = h3 ? h3.textContent : 'Product Specification';

        // set download link (just prints for now)
        modalDownload.onclick = function(e){
          e.preventDefault();
          printModalSpecSheet();
        };

        // show modal
        bsModal.show();
      }

      function printModalSpecSheet(){
        // find the spec sheet in modal
        const sheet = modalBody.querySelector('.spec-sheet-container') || modalBody.firstElementChild;
        if(!sheet){
          window.print();
          return;
        }

        // Mark sheet as print-target
        sheet.classList.add('spec-sheet-print-target');

        // add body class to hide everything else via @media print
        document.body.classList.add('print-only');

        // call print after short delay so classes apply
        setTimeout(() => {
          window.print();
          // cleanup
          document.body.classList.remove('print-only');
          sheet.classList.remove('spec-sheet-print-target');
        }, 120);
      }

      // On select change open modal
      select.addEventListener('change', function(){
        const id = this.value;
        if(!id) return;
        openSpecById(id);
        // reset select optionally: this.value = '';
      });

      // also make placeholder clickable: if user clicks placeholder we open whichever selected
      document.getElementById('spec-placeholder').addEventListener('click', function(){
        const id = select.value;
        if(id) openSpecById(id);
      });

      // expose helper for dev console if needed
      window.openSpecById = openSpecById;
    })();
  </script>

</body>
</html>
