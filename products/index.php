<?php include 'header.php'; ?>

<?php
// PRODUCTS DATA - prices have been removed (use RFQ to request pricing)
$products = [
  ['id' => 'hs-90a', 'title' => 'HS-90A', 'category' => 'Portable', 'image' => '/assets/products/HS-90A.png', 'short' => 'Pick up to 4+ gases'],
  ['id' => 'hs-bh4as', 'title' => 'HS-BH4AS', 'category' => 'Portable', 'image' => '/assets/products/HS-BH4AS.png', 'short' => 'CO₂, H₂S, O₂, EX detection'],
  ['id' => 'hs-k100', 'title' => 'HS-K100', 'category' => 'Portable', 'image' => '/assets/products/HS-K100.png', 'short' => 'CNG & LPG detection'],

  ['id' => 'hs-dx401', 'title' => 'HS-DX401', 'category' => 'Fixed', 'image' => '/assets/products/HS-DX401.png', 'short' => 'Multi-gas fixed detector'],
  ['id' => 'hs-dx401-2', 'title' => 'HS-DX401 (EX)', 'category' => 'Fixed', 'image' => '/assets/products/HS-DX401-2.png', 'short' => 'CO₂, H₂S, O₂, EX detection'],
  ['id' => 'hs-bh60', 'title' => 'HS-BH60', 'category' => 'Fixed', 'image' => '/assets/products/HS-BH60.png', 'short' => 'CNG & LPG detection'],

  ['id' => 'rs485', 'title' => 'HS-RS485', 'category' => 'Smart', 'image' => '/assets/products/RS485.png', 'short' => 'Digital gas control panel up to 8-port'],
  ['id' => 'hs-sk042', 'title' => 'HS-SK042', 'category' => 'Smart', 'image' => '/assets/products/HS-SK042.png', 'short' => 'Explosion-proof industrial smoke sensor'],
  ['id' => 'hs-ba20', 'title' => 'HS-BA20', 'category' => 'Smart', 'image' => '/assets/products/HS-BA20.png', 'short' => 'High-decibel fire alarm'],

  ['id' => 'hs-cpf038', 'title' => 'HS-CPF038', 'category' => 'Suppression', 'image' => '/assets/products/HS-CPF038.png', 'short' => '2 Zone Fire Alarm Panel'],
  ['id' => 'hs-gc405', 'title' => 'HS-GC405', 'category' => 'Suppression', 'image' => '/assets/products/HS-GC405.png', 'short' => 'CO₂ Cylinder'],
  ['id' => 'hs-fp134', 'title' => 'HS-FP134', 'category' => 'Suppression', 'image' => '/assets/products/HS-FP134.png', 'short' => 'Fire Pump Set (from 250 GPM+)']
];


// Map products into the 4 visual categories used on the design
$category_map = [
  'Portable Gas Detectors' => 'Portable',
  'Fixed Gas Detectors' => 'Fixed',
  'Smart Protection Suite' => 'Smart',
  'Fire Suppression Systems' => 'Suppression'
];

// group products by our 4 categories
$groups = [];
foreach ($category_map as $label => $key) {
  $groups[$label] = array_values(array_filter($products, function($p) use ($key) {
    return (isset($p['category']) && strcasecmp($p['category'], $key) === 0);
  }));
}
?>

<!-- Hero / page intro (keeps your style but tighter) -->
<section class="products-hero py-5 text-white">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h1 class="display-5 fw-bold mt-2 "style="color: #22338B; font-size: 2.5rem; font-weight: 700;">Products & Equipment</h1>
        <p class="lead text-white-75 mt-3" style="max-width:780px; " style="max-width: font-family: 'Source Sans 3', 720px;margin-top: 0;
  margin-bottom: 1rem;>
          Trusted gas detection, fire protection, and smart safety systems — engineered for industrial reliability across West & Central Africa.
        </p>
      </div>
      <div class="col-md-4 text-md-end d-none d-md-block">
        <a style="background-color: #f12f20;
  color: #FFFFFF;
  font-family: 'Montserrat', sans-serif;
  font-weight: 600;
  text-transform: uppercase;
  padding: 12px 24px;
  border-radius: 8px;
  transition: background-color 0.3s ease;" href="../request-for-quote?product=RS485" class="btn btn-cta mt-auto">Request a Quote</a>
      </div>
    </div>
  </div>
</section>

<!-- Filters -->
<section class="py-3" style="background: #F4F6F8">
  <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
    <div class="d-flex gap-2 align-items-center" >
      <label class="small text-muted mb-0">Filter:</label>
      <button class="filter-btn btn btn-sm btn-outline-secondary active" data-filter="all" >All</button>
      <?php foreach (array_keys($category_map) as $label): ?>
        <button class="filter-btn btn btn-sm btn-outline-secondary" data-filter="<?php echo htmlspecialchars($label); ?>" style="width: 8rem;"><?php echo htmlspecialchars($label); ?></button>
      <?php endforeach; ?>
    </div>

    <div class="ms-auto w-100 w-md-auto">
      <input id="productSearch" class="form-control form-control-sm" placeholder="Search products..." />
    </div>
  </div>
</section>

<!-- Category bands (visual style like image) -->
<!-- Category bands (render up to 3 items each; "View products" links to category page) -->
<section id="catalog" class="py-0">
  <div class="container-fluid px-0">
    <?php $i = 0; foreach ($groups as $label => $items): $i++; ?>
      <?php
        // alternate background tints (light / slightly darker)
        $bgClass = ($i % 2 === 1) ? 'band-light' : 'band-muted';
        // limit to 3 items max for each band
        $itemsToShow = array_slice($items, 0, 3);
      ?>
      <div class="category-band <?php echo $bgClass; ?>" data-category="<?php echo htmlspecialchars($label); ?>">
        <div class="container py-5">
          <div class="row align-items-center">
            <!-- Left column: header + description -->
            <div class="col-lg-4 mb-4 mb-lg-0">
              <h3 class="category-title" style="color: #212529;"><?php echo htmlspecialchars($label); ?></h3>
              <p class="category-tagline text-uppercase  fw-semibold" >
                <?php
                  if ($label === 'Portable Gas Detectors') {
                    echo 'Certified protection, anytime, anywhere.';
                  } elseif ($label === 'Fixed Gas Detectors') {
                    echo 'Permanent protection, compliance assured';
                  } elseif ($label === 'Smart Protection Suite') {
                    echo 'Early detection, zero compromise';
                  } else {
                    echo 'Reliable fire safety, full compliance.';
                  }
                ?>
              </p>
              <p style="max-width: font-family: 'Source Sans 3', 600px;margin-top: 0;
  margin-bottom: 1rem; class="category-tagline text-muted ">
                <?php
                  if ($label === 'Portable Gas Detectors') {
                    echo 'When safety cannot fail, our portable gas detector deliver. Multiple-gas high-accuracy and rugged, they empower your workforce to act fast, meet regulations, and protect your reputation.';
                  } elseif ($label === 'Fixed Gas Detectors') {
                    echo 'Built for critical sites. Horizon Segments fixed gas detectors provide nonstop multi-gas monitoring. With advanced sensors, automated alerts, and certified reliability, they safeguard people, equipment, and operations while meeting the toughest industry standards.';
                  } elseif ($label === 'Smart Protection Suite') {
                    echo 'Delivers nonstop protection through explosion-proof smoke sensors, high-decibel buzzer alarms, and advanced 8 port digital gas control panels. With precision detection, instant alerts, and certified reliability, the suite safeguards people, assets, and operations while ensuring full compliance with industry standard.';
                  } else {
                    echo 'Provides nonestop protection through powerful fire pumps, automatic CO2 cylinders, and intelligent 2 zone fire alerm panels. With rapid response, precise detection, and certified reliability, the system safeguards people assets, and operations while ensuring compliance.';
                  }
                ?>
              </p>
              <!-- link to the new category page (sanitized) -->
              <a href="products-category?cat=<?php echo urlencode($label); ?>" class="btn btn-outline-primary btn-sm mt-2">View products</a>
            </div>

            <!-- Right column: product tiles (max 3) -->
            <div class="col-lg-8">
              <div class="row g-3 product-tiles">
                <?php if (empty($itemsToShow)): ?>
                  <div class="col-12">
                    <div class="empty-msg">No products available in this category yet.</div>
                  </div>
                <?php else: ?>
                  <?php foreach ($itemsToShow as $p): ?>
                    <div class="col-md-4 col-sm-6 product-tile" data-title="<?php echo htmlspecialchars($p['title']); ?>">
                      <div class="card product-card h-100 border-0 shadow-sm text-center">
                        <div class="product-img" style="background-image:url('<?php echo htmlspecialchars($p['image']); ?>')"></div>
                        <div class="card-body py-3">
                          <h5 class="product-name mb-1"><?php echo htmlspecialchars($p['title']); ?></h5>
                          <div class="product-short small text-muted mb-2"><?php echo htmlspecialchars($p['short']); ?></div>
                          <a style="background-color: #F12F20;
  color: #FFFFFF;
  font-family: 'Montserrat', sans-serif;
  font-weight: 600;
  text-transform: uppercase;
  padding: 12px 24px;
  border-radius: 8px;
  transition: background-color 0.3s ease;" href="../request-for-quote?product=<?php echo urlencode($p['title']); ?>" class="btn btn-cta btn-sm mt-2">Request Quote</a>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<div id="specification"  class="container my-5 py-5 no-print bg-white"  >
<section id="resources" class="py-5">
  <div class="container">
    <!-- Section Heading -->
    <div class="text-center mx-auto" style="max-width: 900px;">
        <h2 class="" style="color:#22338b;font-weight:700;font-size:2rem;">Product Specification Sheets</h2>
        <p class="text-muted mb-4">Select a product from the dropdown menu to view its detailed technical datasheet. You can download version a PDF directly from the sheet.</p>
    </div>

    <!-- Product Dropdown -->
    <div class="row justify-content-center mt-4">
      <div class="col-12 col-md-8 text-center">
        <label for="productDropdown" class="form-label">
          Select a Product
        </label>
        <div class="dropdown d-inline-block w-100">
          <button style="border: 1px solid #22338b; background: rgba(128, 128, 128, 0.1); " id="productDropdown"
                  type="button"
                  class="btn  dropdown-toggle font-montserrat  w-100"
                  data-bs-toggle="dropdown"
                  aria-expanded="false">
            -- Please choose a product --
          </button>
          <ul class="dropdown-menu dropdown-menu-end w-100 shadow">
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-hs-bh4a">Portable Multi-Gas Detector (HS-BH4A)</a></li>
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-bh-50">Digital Gas Control Panel (BH-50)</a></li>
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-hs-dx401">Fixed Gas Detector (HS-DX401)</a></li>
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-bh-90a">Portable Gas Detector (BH-90A)</a></li>
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-k40">Portable Multi-Gas Detector (K40)</a></li>
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-k-600m">Portable 6-in-1 Multi-Gas Detector (K-600M)</a></li>
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-hs-bh-4s">Portable Multi-Gas Detector (HS-BH-4S)</a></li>
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-four-channel-panel">Four Channels Gas Control Panel</a></li>
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-hp-882a">Digital Noise Meter (HoldPeak HP-882A)</a></li>
            <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modal-water-analyzer">Handheld Multi-Parameter Water Analyzer</a></li>
          </ul>
        </div>
      </div>
    </div>

    
  </div>
</section>
</div>
<div class="modal fade" id="modal-hs-bh4a" tabindex="-1" aria-labelledby="modalLabel-hs-bh4a" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-hs-bh4a">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="hs-bh4a-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Portable Multi-Gas Detector (HS-BH4A)</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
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
                        <table class="table table-bordered">
                            <thead class="bg-light"><tr><th>Gas</th><th>Range</th><th>Low Alarm</th><th>High Alarm</th><th>Resolution</th></tr></thead>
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
                            <tr><th>Working Environment</th><td>-20℃~50℃, <95%RH (no dew)</td></tr>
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
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-bh-50" tabindex="-1" aria-labelledby="modalLabel-bh-50" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-bh-50">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="bh-50-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Digital Gas Control Panel (BH-50)</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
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
                            <tr><th>Response Time</th><td><10s</td></tr>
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
                            <tr><th>Working Humidity</th><td><95%RH</td></tr>
                            <tr><th>Overall Size</th><td>230mm x 380mm x 100mm</td></tr>
                        </table>

                        <h5>7. Power</h5>
                        <table>
                            <tr><th>Main Power</th><td>AC220V ± 10%</td></tr>
                            <tr><th>Consumption</th><td>≤5W</td></tr>
                            <tr><th>Detector Power Supply (Output)</th><td>DC24V ± 25%</td></tr>
                        </table>
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-hs-dx401" tabindex="-1" aria-labelledby="modalLabel-hs-dx401" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-hs-dx401">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="hs-dx401-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Fixed Gas Detector (HS-DX401)</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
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
                        <table class="table table-bordered">
                            <thead class="bg-light"><tr><th>Gas</th><th>Range</th><th>Low Alarm</th><th>High Alarm</th><th>Resolution</th></tr></thead>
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
                            <tr><th>Indication Error</th><td>CH₄: ≤±5%FS; O₂: ≤±3%FS; CO: ±5 PPM or ±10%; H₂S: ±2 PPM or ±10%</td></tr>
                        </table>

                        <h5>4. Alarm & Indication</h5>
                        <table>
                            <tr><th>Display</th><td>Color LCD display</td></tr>
                            <tr><th>Indication</th><td>Indicator light for normal, low alarm, high alarm, and fault status</td></tr>
                        </table>

                        <h5>5. Outputs</h5>
                        <table>
                            <tr><th>Relay Output</th><td>Two sets of relay outputs</td></tr>
                            <tr><th>Contact Capacity</th><td>30V DC 3A / 250V AC 3A</td></tr>
                            <tr><th>Signal Output</th><td>Standard RS485 (MODBUS RTU protocol)</td></tr>
                        </table>

                        <h5>6. Environmental & Physical Specifications</h5>
                        <table>
                            <tr><th>Working Temperature</th><td>-10℃ - 55℃</td></tr>
                            <tr><th>Working Humidity</th><td>≤95%RH, no dew</td></tr>
                            <tr><th>Work Pressure</th><td>86-106kPa</td></tr>
                            <tr><th>Protection Level</th><td>IP66</td></tr>
                            <tr><th>Explosion-proof Grade</th><td>Ex db IIC T6 Gb / Ex tb IIIC T80°C Db</td></tr>
                            <tr><th>Shell Material</th><td>Die-cast aluminum</td></tr>
                            <tr><th>Dimensions</th><td>227 x 154 x 106mm</td></tr>
                            <tr><th>Weight</th><td>≤1.9kg</td></tr>
                        </table>

                        <h5>7. Power</h5>
                        <table>
                            <tr><th>Operating Voltage</th><td>DC(24 ± 3.6)V</td></tr>
                        </table>
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-bh-90a" tabindex="-1" aria-labelledby="modalLabel-bh-90a" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-bh-90a">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="bh-90a-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Portable Gas Detector (BH-90A)</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
                        </div>

                        <h5>1. General Description</h5>
                        <table>
                            <tr><th>Product Type</th><td>Economical single gas detector</td></tr>
                            <tr><th>Application</th><td>Explosion proof, toxic gas leak rescue, underground pipe, mine, metallurgy, chemical, tunnel, etc.</td></tr>
                            <tr><th>Sensor Support</th><td>Can support more than 30 types of sensors</td></tr>
                        </table>

                        <h5>2. Detected Gases & Ranges (Default)</h5>
                        <table class="table table-bordered">
                            <thead class="bg-light"><tr><th>Gas</th><th>Range</th><th>Resolution</th></tr></thead>
                            <tbody>
                                <tr><td>Ex (Combustible)</td><td>0-100%LEL</td><td>1%LEL</td></tr>
                                <tr><td>O₂ (Oxygen)</td><td>0-30%VOL</td><td>0.1%VOL</td></tr>
                                <tr><td>H₂S (Hydrogen Sulfide)</td><td>0-100PPM</td><td>1PPM</td></tr>
                                <tr><td>CO (Carbon Monoxide)</td><td>0-1000PPM</td><td>1PPM</td></tr>
                            </tbody>
                        </table>

                        <h5>3. Performance Specifications</h5>
                        <table>
                            <tr><th>Response Time</th><td>T<60s</td></tr>
                            <tr><th>Sensor Life</th><td>2 years</td></tr>
                        </table>

                        <h5>4. Alarm & Indication</h5>
                        <table>
                            <tr><th>Display</th><td>1.77 inch LCD display</td></tr>
                            <tr><th>Alarm Methods</th><td>Sound, light, and vibration</td></tr>
                        </table>

                        <h5>5. Environmental & Physical Specifications</h5>
                        <table>
                            <tr><th>Working Environment</th><td>-10℃ - 55℃, <95%RH</td></tr>
                            <tr><th>Protection Grade</th><td>IP65</td></tr>
                            <tr><th>Explosion-proof Level</th><td>Ex ib II B T3 Gb</td></tr>
                            <tr><th>Dimensions</th><td>109 x 60 x 30mm</td></tr>
                            <tr><th>Weight</th><td>130g</td></tr>
                        </table>

                        <h5>6. Power</h5>
                        <table>
                            <tr><th>Power Source</th><td>Built-in large rechargeable lithium battery</td></tr>
                            <tr><th>Working Time</th><td>> 10 hours</td></tr>
                            <tr><th>Charging Time</th><td>4-6 hours</td></tr>
                        </table>
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-k40" tabindex="-1" aria-labelledby="modalLabel-k40" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-k40">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="k40-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Portable Multi-Gas Detector (K40)</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
                        </div>

                        <h5>1. General Description</h5>
                        <table>
                            <tr><th>Product Type</th><td>Portable multi-gas detector</td></tr>
                            <tr><th>Application</th><td>Oil, chemical, environmental protection, metallurgy, refining, gas transmission, agriculture, etc.</td></tr>
                            <tr><th>Sampling Method</th><td>Natural diffusion</td></tr>
                            <tr><th>Sensor Support</th><td>Supports more than 30 types of sensors</td></tr>
                        </table>

                        <h5>2. Detected Gases & Ranges (Default)</h5>
                        <table class="table table-bordered">
                            <thead class="bg-light"><tr><th>Gas</th><th>Range</th><th>Resolution</th></tr></thead>
                            <tbody>
                                <tr><td>Ex (Combustible)</td><td>0-100%LEL</td><td>1%LEL</td></tr>
                                <tr><td>O₂ (Oxygen)</td><td>0-30%VOL</td><td>0.1%VOL</td></tr>
                                <tr><td>H₂S (Hydrogen Sulfide)</td><td>0-100PPM</td><td>1PPM</td></tr>
                                <tr><td>CO (Carbon Monoxide)</td><td>0-1000PPM</td><td>1PPM</td></tr>
                            </tbody>
                        </table>

                        <h5>3. Performance Specifications</h5>
                        <table>
                            <tr><th>Sensor</th><td>High quality gas sensors</td></tr>
                            <tr><th>Sensor Life</th><td>2 years</td></tr>
                        </table>

                        <h5>4. Alarm & Indication</h5>
                        <table>
                            <tr><th>Alarm Methods</th><td>Sound, light, vibration, and display</td></tr>
                        </table>

                        <h5>5. Environmental & Physical Specifications</h5>
                        <table>
                            <tr><th>Working Humidity</th><td>≤ 95%RH</td></tr>
                            <tr><th>Explosion-proof Grade</th><td>Ex ib IIB T3 Gb</td></tr>
                            <tr><th>Construction</th><td>High-strength engineering plastics and composite non-slip rubber</td></tr>
                            <tr><th>Features</th><td>Waterproof, dustproof, explosion-proof</td></tr>
                            <tr><th>Dimensions</th><td>137 x 72 x 32mm</td></tr>
                        </table>

                        <h5>6. Power</h5>
                        <table>
                            <tr><th>Power Source</th><td>DC 3.7V , 1800mAh large capacity battery</td></tr>
                        </table>
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-k-600m" tabindex="-1" aria-labelledby="modalLabel-k-600m" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-k-600m">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="k-600m-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Portable 6-in-1 Multi-Gas Detector (K-600M)</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment LLC logo" class="" style="height:80px;">
                        </div>

                        <h5>1. General Description</h5>
                        <table>
                            <tr><th>Product Type</th><td>Portable 6 in 1 multi-gas detector with built-in pump</td></tr>
                            <tr><th>Sampling</th><td>Built-in pump (1-6 grades adjustable)</td></tr>
                            <tr><th>Gases Detected</th><td>6 in 1 ; supports hundreds of gases including VOCs, PM2.5, PM10, temperature, and humidity</td></tr>
                            <tr><th>Features</th><td>External TF memory card support, Bluetooth (printer/APP), GPS, 4G transmission, Connects to computer</td></tr>
                        </table>

                        <h5>2. Detected Gases & Ranges (Example)</h5>
                        <table class="table table-bordered">
                            <thead class="bg-light"><tr><th>Gas</th><th>Range</th><th>Low Alarm</th><th>High Alarm</th><th>Resolution</th></tr></thead>
                            <tbody>
                                <tr><td>EX</td><td>0-100%LEL</td><td>20%LEL</td><td>50%LEL</td><td>1%LEL</td></tr>
                                <tr><td>H₂S</td><td>0-100PPM</td><td>10PPM</td><td>35PPM</td><td>1PPM</td></tr>
                                <tr><td>CO</td><td>0-1000PPM</td><td>50PPM</td><td>150PPM</td><td>1PPM</td></tr>
                                <tr><td>O₂</td><td>0-30.0%VOL</td><td>19.5%VOL</td><td>23.5%VOL</td><td>0.1%VOL</td></tr>
                                <tr><td>CO₂</td><td>0-5.00%VOL</td><td>1.00%VOL</td><td>2.00%VOL</td><td>0.01%VOL</td></tr>
                                <tr><td>NO₂</td><td>0-20.0PPM</td><td>5.0PPM</td><td>10.0PPM</td><td>0.1PPM</td></tr>
                                <tr><td>Temp</td><td>-40℃ - 125℃</td><td>-</td><td>-</td><td>-</td></tr>
                                <tr><td>Humidity</td><td>0-100%RH</td><td>-</td><td>-</td><td>-</td></tr>
                            </tbody>
                        </table>

                        <h5>3. Performance Specifications</h5>
                        <table>
                            <tr><th>Response Time (T90)</th><td><30s</td></tr>
                            <tr><th>Sensor Life</th><td>2 years</td></tr>
                        </table>

                        <h5>4. Alarm & Indication</h5>
                        <table>
                            <tr><th>Display</th><td>3.5 inch colored LCD</td></tr>
                            <tr><th>Alarm Types</th><td>Sound, light, vibration, curve display, fall alarm, pump failure alarm, TWA/STEL alarm</td></tr>
                        </table>

                        <h5>5. Environmental & Physical Specifications</h5>
                        <table>
                            <tr><th>Working Environment</th><td>-10℃ - 50℃, <95%RH</td></tr>
                            <tr><th>Protection Grade</th><td>IP65</td></tr>
                            <tr><th>Explosion-proof Grade</th><td>Exib IIC T4 Gb</td></tr>
                            <tr><th>Shell Material</th><td>High-strength ABS</td></tr>
                            <tr><th>Dimensions</th><td>231 x 67 x 60mm</td></tr>
                            <tr><th>Weight</th><td>600g</td></tr>
                        </table>

                        <h5>6. Power</h5>
                        <table>
                            <tr><th>Power Source</th><td>4000mA rechargeable lithium battery</td></tr>
                            <tr><th>Working Time</th><td>> 10 hours</td></tr>
                            <tr><th>Charging Time</th><td>< 5 hours</td></tr>
                        </table>
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-hs-bh-4s" tabindex="-1" aria-labelledby="modalLabel-hs-bh-4s" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-hs-bh-4s">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="hs-bh-4s-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Portable Multi-Gas Detector (HS-BH-4S)</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
                        </div>

                        <h5>1. General Description</h5>
                        <table>
                            <tr><th>Product Type</th><td>Portable Multi-Gas Detector</td></tr>
                            <tr><th>Application</th><td>Used in areas where explosion-proof is required or toxic gas leaks, such as underground channels or mining</td></tr>
                            <tr><th>Gases Detected</th><td>Combustible gas, O₂, and two other types of toxic gases</td></tr>
                            <tr><th>Sampling Method</th><td>Natural diffusion</td></tr>
                            <tr><th>Operating Principle</th><td>Electrochemical and Catalytic sensor</td></tr>
                        </table>

                        <h5>2. Detected Gases & Ranges</h5>
                        <table class="table table-bordered">
                            <thead class="bg-light"><tr><th>Gas</th><th>Range</th><th>Low Alarm</th><th>High Alarm</th><th>Resolution</th></tr></thead>
                            <tbody>
                                <tr><td>EX</td><td>(0-100)%LEL</td><td>20%LEL</td><td>50%LEL</td><td>1%LEL</td></tr>
                                <tr><td>H₂S</td><td>(0-100) ppm</td><td>10ppm</td><td>35ppm</td><td>1ppm</td></tr>
                                <tr><td>CO</td><td>(0-1000) ppm</td><td>50ppm</td><td>150ppm</td><td>1ppm</td></tr>
                                <tr><td>O₂</td><td>(0-30) %vol</td><td>19.5%vol</td><td>23.5%vol</td><td>0.1%vol</td></tr>
                            </tbody>
                        </table>

                        <h5>3. Performance Specifications</h5>
                        <table>
                            <tr><th>Accuracy</th><td><±5%FS</td></tr>
                            <tr><th>Response Time</th><td>T90<30s</td></tr>
                            <tr><th>Sensor Life</th><td>2 years</td></tr>
                        </table>

                        <h5>4. Alarm & Indication</h5>
                        <table>
                            <tr><th>Display</th><td>CSTN colorful LCD</td></tr>
                            <tr><th>Indication Methods</th><td>LCD displays real-time and system status. LED, audio, and vibration alert for gas leakage, fault, and low voltage.</td></tr>
                        </table>

                        <h5>5. Environmental & Physical Specifications</h5>
                        <table>
                            <tr><th>Working Environment</th><td>-20℃~50℃, <95%RH (no dew)</td></tr>
                            <tr><th>Explosion-proof Grade</th><td>Ex ib IIB T3 Gb</td></tr>
                            <tr><th>Construction</th><td>High strength engineering plastics and compound anti-slippery rubber</td></tr>
                            <tr><th>Features</th><td>Water-proof, dust-proof, and explosion-proof</td></tr>
                            <tr><th>Dimensions</th><td>130 x 67 x 30mm</td></tr>
                            <tr><th>Weight</th><td>400g</td></tr>
                        </table>

                        <h5>6. Power</h5>
                        <table>
                            <tr><th>Power Source</th><td>DC3.7V Li-on battery, 1800mAh</td></tr>
                            <tr><th>Working Time</th><td>> 8h continuously (without alarming)</td></tr>
                            <tr><th>Charging Time</th><td>6h-8h</td></tr>
                        </table>
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-four-channel-panel" tabindex="-1" aria-labelledby="modalLabel-four-channel-panel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-four-channel-panel">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="four-channel-panel-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Four Channels Gas Control Panel</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
                        </div>

                        <h5>1. General Description</h5>
                        <table>
                            <tr><th>Product Type</th><td>One-channel / two-channels / four-channels gas control panel</td></tr>
                            <tr><th>Installation Method</th><td>Cabinet installation</td></tr>
                            <tr><th>Working Method</th><td>Continuous working</td></tr>
                        </table>

                        <h5>2. System Capacity & I/O</h5>
                        <table>
                            <tr><th>Input Signal</th><td>4-20mA analog signal input</td></tr>
                            <tr><th>Capacity</th><td>Each channel can connect with 1pc 4-20mA gas detector</td></tr>
                            <tr><th>Output Signal</th><td>4-20mA analog signal output (to connect with DCS or other equipment)</td></tr>
                            <tr><th>Relay Output</th><td>24 relay outputs</td></tr>
                            <tr><th>Relay Capacity</th><td>Free contact with capacity 5A/AC220V</td></tr>
                        </table>

                        <h5>3. Performance Specifications</h5>
                        <table>
                            <tr><th>Response Time</th><td><10s</td></tr>
                            <tr><th>Cable Requirement</th><td>RVVP, 3-line, ≥ 1.5 mm²</td></tr>
                        </table>

                        <h5>4. Alarm & Indication</h5>
                        <table>
                            <tr><th>Display</th><td>LED displays real-time and system status</td></tr>
                            <tr><th>Indication Methods</th><td>LED indicates alarm or fault status. Visual and audible signal for gas leakage alarm and fault alert.</td></tr>
                        </table>

                        <h5>5. Environmental & Physical Specifications</h5>
                        <table>
                            <tr><th>Working Condition (Temp)</th><td>-10°C~40°C</td></tr>
                            <tr><th>Working Condition (Humidity)</th><td>< 95%RH</td></tr>
                            <tr><th>Dimension</th><td>37cm x 22cm x 8cm</td></tr>
                        </table>

                        <h5>6. Power</h5>
                        <table>
                            <tr><th>Power Supply (Optional)</th><td>AC220V±15%, 50Hz±1%</td></tr>
                            <tr><th>Consumption</th><td>≤5W/channel</td></tr>
                        </table>
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-hp-882a" tabindex="-1" aria-labelledby="modalLabel-hp-882a" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-hp-882a">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="hp-882a-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Digital Noise Meter (HoldPeak HP-882A)</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
                        </div>

                        <h5>1. General Description</h5>
                        <table>
                            <tr><th>Product Type</th><td>Digital Noise Meter</td></tr>
                            <tr><th>Model</th><td>HoldPeak HP-882A</td></tr>
                            <tr><th>Calibration</th><td>Calibrated using IEC 61672-3 standards, compliance to ISO 9001, traceable to NIST</td></tr>
                        </table>

                        <h5>2. Measurement Specifications</h5>
                        <table>
                            <tr><th>Measuring Range (A-Weighting)</th><td>30~130dBA</td></tr>
                            <tr><th>Measuring Range (C-Weighting)</th><td>30~130dBc</td></tr>
                            <tr><th>Accuracy</th><td>±1.5dB</td></tr>
                            <tr><th>Resolution</th><td>0.1dB</td></tr>
                            <tr><th>Frequency Range</th><td>31.5Hz - 8.5KHz</td></tr>
                            <tr><th>Linearity Range</th><td>50dB</td></tr>
                            <tr><th>Microphone</th><td>1/2 inch Electret Condenser microphone</td></tr>
                            <tr><th>Sampling Frequency</th><td>2 times/sec</td></tr>
                            <tr><th>Frequency Weighting</th><td>A&C</td></tr>
                            <tr><th>Time Weighting</th><td>Fast/Slow</td></tr>
                        </table>

                        <h5>3. Features & Indication</h5>
                        <table>
                            <tr><th>Display</th><td>5 Digits LCD; Digital Display or Graph Display</td></tr>
                            <tr><th>Backlight</th><td>Yes</td></tr>
                            <tr><th>Data Hold</th><td>Max Data Hold</td></tr>
                            <tr><th>Output</th><td>AC/DC Output</td></tr>
                            <tr><th>Bar Graph</th><td>Yes</td></tr>
                        </table>

                        <h5>4. Environmental & Physical Specifications</h5>
                        <table>
                            <tr><th>Dimension</th><td>220 x 67 x 32mm</td></tr>
                            <tr><th>Weight</th><td>210g</td></tr>
                        </table>

                        <h5>5. Power</h5>
                        <table>
                            <tr><th>Battery Type</th><td>9V (6F22) x 1</td></tr>
                        </table>
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-water-analyzer" tabindex="-1" aria-labelledby="modalLabel-water-analyzer" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-montserrat" id="modalLabel-water-analyzer">Product Specification Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="water-analyzer-spec" class="spec-sheet-container">
                        <div class="spec-sheet-header">
                            <div class="spec-sheet-title">
                                <h2>Product Specification Sheet</h2>
                                <h3>Handheld Multi-Parameter Water Analyzer</h3>
                            </div>
                            <img src="../assets/images/logo.png" alt="Horizon Segment logo" class="" style="height:80px;">
                        </div>

                        <h5>1. General Description</h5>
                        <table>
                            <tr><th>Product Type</th><td>Handheld multi-parameter measuring instrument</td></tr>
                            <tr><th>Measurable Parameters</th><td>Temp, DO, Conductivity, pH, Salinity, Turbidity, Chlorophyll, Blue-green algae, ORP, Oil in water, COD, TOC, BOD, TSS, Ammonium, Nitrate</td></tr>
                            <tr><th>Features</th><td>Automatically recognizes sensors; sensor calibration; RS485/MODBUS output</td></tr>
                        </table>

                        <h5>2. Sensor (Probe) Specifications</h5>
                        <table class="table table-bordered">
                            <thead class="bg-light"><tr><th>Probe Type</th><th>Principle</th><th>Range</th><th>Accuracy</th><th>Resolution/Limit</th></tr></thead>
                            <tbody>
                                <tr><td>Fluorescence DO</td><td>Fluorescence</td><td>0-20mg/L or 0-200% sat</td><td>±0.3 mg/L</td><td>0.01mg/L</td></tr>
                                <tr><td>4-electrode Cond/TDS/Sal</td><td>4 electrode</td><td>0.1-500 mS/cm (Cond); 0-500ppt (TDS/Sal)</td><td>1.5% FS</td><td>-</td></tr>
                                <tr><td>2-electrode Cond/TDS</td><td>2 electrode</td><td>0-9999uS/cm or 0-100 mS/cm (Cond); 0-10000ppm (TDS)</td><td>2.5% FS</td><td>-</td></tr>
                                <tr><td>Turbidity</td><td>90° light scattering</td><td>0-3000 NTU (High) or 0-100 NTU (Low)</td><td>< 10% or 0.3 NTU</td><td>0.01NTU</td></tr>
                                <tr><td>Digital pH</td><td>Electrode</td><td>0-14pH</td><td>±0.02pH</td><td>0.01</td></tr>
                                <tr><td>Chlorophyll</td><td>Fluorescence</td><td>0-400 µg/L</td><td>-</td><td>Detection Limit: 0.1 µg/L</td></tr>
                                <tr><td>Blue-green Algae</td><td>Fluorescence</td><td>0-200,000 cells/mL</td><td>-</td><td>Detection Limit: 300 cells/mL</td></tr>
                                <tr><td>Digital ORP</td><td>Electrode</td><td>±1000mV</td><td>±0.2mV</td><td>-</td></tr>
                                <tr><td>Oil in Water</td><td>Fluorescence</td><td>0-50 mg/L</td><td>±3% F.S</td><td>-</td></tr>
                                <tr><td>COD/TOC/BOD</td><td>UV absorption</td><td>0.1-1500mg/L (COD); 0.1-750mg/L (TOC); 0.1-900mg/L (BOD)</td><td><5%</td><td>-</td></tr>
                                <tr><td>TSS</td><td>135° backlight</td><td>0-50000 or 0-120000mg/L</td><td>< 10% or 10mg/L</td><td>-</td></tr>
                                <tr><td>Ammonium Ion (NH4+)</td><td>Electrode</td><td>0-1000 mg/L</td><td>±5% F.S.</td><td>-</td></tr>
                                <tr><td>Nitrate</td><td>Electrode</td><td>0-1000 mg/L</td><td>±5% F.S.</td><td>-</td></tr>
                            </tbody>
                        </table>
                        <div class="text-end mt-4 no-print">
                            <button class="btn-segment-red" onclick="window.print()">Download as PDF</button>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </div>


<!-- Minimal footer spacing before footer include -->
<div class="py-5"></div>

<!-- JS: filter buttons + search (lightweight) -->
<script>
document.addEventListener('DOMContentLoaded', function(){
  const filterBtns = Array.from(document.querySelectorAll('.filter-btn'));
  const bands = Array.from(document.querySelectorAll('.category-band'));
  const search = document.getElementById('productSearch');

  function setActiveButton(btn) {
    filterBtns.forEach(b=>b.classList.remove('active'));
    if(btn) btn.classList.add('active');
  }

  function showAll() {
    bands.forEach(b => b.style.display = '');
  }
  function showCategory(label) {
    bands.forEach(b => {
      b.style.display = (b.getAttribute('data-category') === label) ? '' : 'none';
    });
  }

  // attach events
  filterBtns.forEach(btn => {
    btn.addEventListener('click', function(){
      const cat = this.dataset.filter;
      setActiveButton(this);
      if(cat === 'all') showAll();
      else showCategory(cat);
      // clear search
      if(search) search.value = '';
    });
  });

  // search: filter product tiles across visible bands
  if(search){
    search.addEventListener('input', function(){
      const q = this.value.trim().toLowerCase();
      document.querySelectorAll('.product-tile').forEach(tile=>{
        const title = tile.querySelector('.product-name')?.textContent.toLowerCase() || '';
        const short = tile.querySelector('.product-short')?.textContent.toLowerCase() || '';
        const show = (title + ' ' + short).includes(q);
        tile.style.display = show ? '' : 'none';
      });
    });
  }
});
</script>

<?php include 'footer.php'; ?>
