<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products</title>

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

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
    <meta property="og:site_name" content="Horizon Segment">
    <meta property="og:title" content="Process Safety & Oilfield Solutions — Horizon Segment">
    <meta property="og:description" content="Gas detection, fire protection, well intervention, water treatment and instrumentation solutions — deployment, calibration & support.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.horizonsegment.com/">
    <meta property="og:image" content="https://www.horizonsegment.com/assets/images/logo.png">
    <meta property="og:image:alt" content="Horizon Segment process safety team at work">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Process Safety & Oilfield Services — Horizon Segment">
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
            "@graph": [{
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
                    "publisher": {
                        "@id": "https://www.horizonsegment.com/#org"
                    }
                }
            ]
        }
    </script>

    <!-- CSS/JS (keep critical CSS inline if possible; defer non-critical JS) -->



</head>

<body>
    <?php include 'header'; ?>
    

    <!-- Page Content Starts -->
    <main class="main pt-5 mt-3">

<?php
// PRODUCTS DATA - prices have been removed (use RFQ to request pricing)
$products = [
  ['id' => 'hs-90a', 'title' => 'HS-90A', 'description' => 'Pick up to 4+ gases', 'category' => 'Portable', 'image' => '../assets/products/HS-90A.png', 'short' => 'Portable Gas Detector'],
  ['id' => 'hs-bh4as', 'title' => 'HS-BH4AS', 'description' => '-', 'category' => 'Portable', 'image' => '../assets/products/HS-BH4AS.png', 'short' => 'Portable Multi Gas Detector'],
  ['id' => 'hs-k100', 'title' => 'HS-K100', 'description' => '-', 'category' => 'Portable', 'image' => '../assets/products/HS-K100.png', 'short' => 'Portable Gas Leak Detector'],

  ['id' => 'hs-dx401', 'title' => 'HS-DX401', 'description' => 'Pick up to 4+ gases', 'category' => 'Fixed', 'image' => '../assets/products/HS-DX401.png', 'short' => 'Fixed Multi-gas detector'],
  ['id' => 'hs-dx401-2', 'title' => 'HS-DX401 (EX)', 'description' => '-', 'category' => 'Fixed', 'image' => '../assets/products/HS-DX401-2.png', 'short' => 'Single Fixed Gas Detector'],
  ['id' => 'hs-bh60', 'title' => 'HS-BH60', 'description' => '-', 'category' => 'Fixed', 'image' => '../assets/products/HS-BH60.png', 'short' => 'Fixed Gas Detector'],

  ['id' => 'rs485', 'title' => 'HS-RS485', 'description' => '-', 'category' => 'Smart', 'image' => '../assets/products/RS485.png', 'short' => 'Digital gas control panel up to 8-port'],
  ['id' => 'hs-sk042', 'title' => 'HS-SK042', 'description' => '-', 'category' => 'Smart', 'image' => '../assets/products/HS-SK042.png', 'short' => 'Explosion-proof industrial smoke sensor'],
  ['id' => 'hs-ba20', 'title' => 'HS-BA20', 'description' => '-', 'category' => 'Smart', 'image' => '../assets/products/HS-BA20.png', 'short' => 'High-decibel fire alarm'],

  ['id' => 'hs-cpf038', 'title' => 'HS-CPF038', 'description' => '-', 'category' => 'Suppression', 'image' => '../assets/products/HS-CPF038.png', 'short' => '2 Zone Fire Alarm Panel'],
  ['id' => 'hs-gc405', 'title' => 'HS-GC405', 'description' => '-', 'category' => 'Suppression', 'image' => '../assets/products/HS-GC405.png', 'short' => 'CO₂ Cylinder'],
  ['id' => 'hs-fp134', 'title' => 'HS-FP134', 'description' => '-', 'category' => 'Suppression', 'image' => '../assets/products/HS-FP134.png', 'short' => 'Fire Pump Set (from 250 GPM+)']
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

<section id="product" class="position-relative text-white overflow-hidden hero-section">
            <div class=" hero-media position-absolute w-100 h-100 top-0 start-0">
                <img src="../assets/images/our-story.jpeg" alt="Horizon Segment Team Discussion" class="hero-img position-absolute w-100 h-100 object-cover">
                
            </div>

            <!-- dark overlay -->
            <div class="hero-overlay position-absolute w-100 h-100 top-0 start-0"></div>



            <!-- content -->
            <div class="section-spacing position-relative py-6" style="z-index: 5;">
                <div class="row hero">
                    <!-- HERO SECTION -->
                    <div class="hero position-relative text-white d-flex ">
                        <div class=" position-absolute top-0 start-0 w-100 h-100"></div>

                        <div class="position-relative z-2">
                            <div class="row">
                                <div class="col-12 col-lg-8 hero-side">
                                    <h1 class="display-4 fw-bold" style="font-family: 'Montserrat' ">
                                        Products And Equipment
                                    </h1>

                                    <p class="lead my-3 text-light ">
                                        Trusted gas detection, fire protection, and smart safety systems — engineered for industrial reliability across West & Central Africa.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

    </section>

<!-- Hero / page intro (keeps your style but tighter) -->
<!-- <section class="products-hero py-5 text-white">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h1 class="display-5 fw-bold mt-2 "style="color: #22338B; font-size: 2.5rem; font-weight: 700;">Products & Equipment</h1>
        <p class="lead text-white-75 mt-3" style="max-width:780px; " style="max-width: font-family: 'Source Sans 3', 720px;margin-top: 0;
  margin-bottom: 1rem;">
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
</section> -->

<!-- Filters -->
<section class="py-3 search" style="background: #F4F6F8">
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
                    <div class="col-lg-4 col-md-4 col-sm-6 col-6 product-tile" data-title="<?php echo htmlspecialchars($p['title']); ?>">

                      <div class="card product-card h-100 border-0 shadow-sm text-center">
                        <div class="product-img" style="background-image:url('<?php echo htmlspecialchars($p['image']); ?>')"></div>
                        <div class="card-body py-3">
                          <h5 class="product-name mb-1"><?php echo htmlspecialchars($p['title']); ?></h5>
                          <h5 class="product-name mb-1"><?php echo htmlspecialchars($p['description']); ?></h5>
                          <div class="product-short small text-muted mb-2"><?php echo htmlspecialchars($p['short']); ?></div>
                          <a  href="../request-for-quote.php?product=<?php echo urlencode($p['title']); ?>" class="btn btn-cta btn-sm mt-2">Request Quote</a>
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
            <li><a class="dropdown-item py-2 "  href="#" data-bs-toggle="modal" data-bs-target="#modal-hs-bh4a">Portable Multi-Gas Detector (HS-BH4A)</a></li>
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
                            <button type="button" class="btn-segment-red print-spec-btn"
                                    data-target="hs-bh4a-spec"
                                    data-title="Portable Multi-Gas Detector (HS-BH4A)">
                                Download as PDF
                            </button>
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
  <button type="button" class="btn-segment-red print-spec-btn"
          data-target="bh-50-spec"
          data-title="Digital Gas Control Panel (BH-50)">
    Download as PDF
  </button>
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
  <button type="button" class="btn-segment-red print-spec-btn"
          data-target="hs-dx401-spec"
          data-title="Fixed Gas Detector (HS-DX401)">
    Download as PDF
  </button>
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
  <button type="button" class="btn-segment-red print-spec-btn"
          data-target="bh-90a-spec"
          data-title="Portable Gas Detector (BH-90A)">
    Download as PDF
  </button>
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
  <button type="button" class="btn-segment-red print-spec-btn"
          data-target="k40-spec"
          data-title="Portable Multi-Gas Detector (K40)">
    Download as PDF
  </button>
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
  <button type="button" class="btn-segment-red print-spec-btn"
          data-target="k-600m-spec"
          data-title="Portable 6-in-1 Multi-Gas Detector (K-600M)">
    Download as PDF
  </button>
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
  <button type="button" class="btn-segment-red print-spec-btn"
          data-target="hs-bh-4s-spec"
          data-title="Portable Multi-Gas Detector (HS-BH-4S)">
    Download as PDF
  </button>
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
  <button type="button" class="btn-segment-red print-spec-btn"
          data-target="four-channel-panel-spec"
          data-title="Four Channels Gas Control Panel">
    Download as PDF
  </button>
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
  <button type="button" class="btn-segment-red print-spec-btn"
          data-target="hp-882a-spec"
          data-title="Digital Noise Meter (HoldPeak HP-882A)">
    Download as PDF
  </button>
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
  <button type="button" class="btn-segment-red print-spec-btn"
          data-target="water-analyzer-spec"
          data-title="Handheld Multi-Parameter Water Analyzer">
    Download as PDF
  </button>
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
    <!--========== MODEL FOR LEGAL FRAMEWORKS ==========-->
        <div class="modal fade" id="policyModal" tabindex="-1" aria-labelledby="policyModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 id="policyModalLabel" class="modal-title"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="d-flex justify-content-center align-items-center bg-light" style="min-height:200px;">
                            <img id="policyModalImage" src="" alt="Legal policy document"
                                class="img-fluid" style="max-height:70vh; width:100%; object-fit:contain;"
                                onerror="this.onerror=null; this.src='/assets/images/placeholder-image.png';">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>


    </main>
         <?php include '../includes/footer.php'; ?>


        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

        <!-- Bootstrap JS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
        <script src="js/script.js"></script>
        <script>
/**
 * printSpecIframe(elementId, title)
 * - Prints only the element with id `elementId` by writing it into a hidden iframe.
 * - This avoids popups and prints only the single spec sheet.
 */
function printSpecIframe(elementId, title = '') {
  var el = document.getElementById(elementId);
  if (!el) {
    console.warn('printSpecIframe: element not found:', elementId);
    return;
  }

  // Clone node to avoid touching the live DOM
  var clone = el.cloneNode(true);

  // Derive base href so relative image paths (../assets/...) resolve correctly inside the iframe
  // Use the current document's path as base so ../ resolves the same way.
  var baseHref = document.location.origin + document.location.pathname;

  // Minimal CSS for PDF/print; extend as needed
  var style = `
    <style>
      @page { margin: 20mm; }
      html,body { height: 100%; margin:0; padding:0; -webkit-print-color-adjust: exact; }
      body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; color:#222; padding:20px; box-sizing: border-box; }
      .spec-sheet-header { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-bottom: 1rem; }
      .spec-sheet-title h2 { font-size:1.25rem; color:#22338b; font-weight:700; margin:0 0 .25rem 0; }
      .spec-sheet-title h3 { font-size:1rem; font-weight:600; margin:0; color:#333; }
      table { width:100%; border-collapse: collapse; margin-top:.5rem; margin-bottom:1rem; font-size:0.95rem; }
      table th, table td { text-align:left; padding:.45rem .5rem; border: 1px solid #ddd; vertical-align: top; }
      table thead th { background:#f7f7f7; font-weight:700; }
      .no-print { display: none !important; }
      tr { page-break-inside: avoid; }
      img { max-width: 160px; height: auto; }
      .page-break { page-break-before: always; }
    </style>
  `;

  // create hidden iframe
  var iframe = document.createElement('iframe');
  iframe.style.position = 'fixed';
  iframe.style.width = '0';
  iframe.style.height = '0';
  iframe.style.border = '0';
  iframe.style.right = '0';
  iframe.style.bottom = '0';
  iframe.setAttribute('aria-hidden', 'true');
  iframe.id = 'print-iframe-' + Date.now();
  document.body.appendChild(iframe);

  // prepare doc content
  var doc = iframe.contentWindow || iframe.contentDocument;
  if (doc.document) doc = doc.document;

  var html = `<!doctype html>
    <html>
      <head>
        <meta charset="utf-8">
        <title>${escapeHtml(title || 'Specification')}</title>
        <base href="${baseHref}">
        ${style}
      </head>
      <body>
        ${clone.outerHTML}
      </body>
    </html>`;

  // Write and print when ready
  try {
    doc.open();
    doc.write(html);
    doc.close();
  } catch (writeErr) {
    console.error('printSpecIframe: write error', writeErr);
    cleanup();
    // fallback to window.open version (may trigger popup blocker)
    fallbackOpenWindow(html, title);
    return;
  }

  // Some browsers need a bit of time to render images/fonts
  iframe.onload = function () {
    setTimeout(doPrint, 250);
  };

  // As a safety: if onload doesn't fire, attempt to print after a timeout
  setTimeout(function () {
    // if iframe still in DOM, try printing
    if (document.getElementById(iframe.id)) doPrint();
  }, 800);

  function doPrint() {
    try {
      // focus and print from the iframe
      iframe.contentWindow.focus();
      // call print
      iframe.contentWindow.print();
    } catch (e) {
      console.error('printSpecIframe: print error', e);
      // fallback
      fallbackOpenWindow(html, title);
    } finally {
      // remove iframe after a small delay to give the print dialog a moment
      setTimeout(cleanup, 800);
    }
  }

  function cleanup() {
    try {
      if (iframe && iframe.parentNode) iframe.parentNode.removeChild(iframe);
    } catch (e) { /* silent */ }
  }

  function fallbackOpenWindow(htmlContent, titleFallback) {
    // fallback behaviour: open new tab/window (may be blocked)
    var w = window.open('', '_blank', 'noopener,noreferrer');
    if (!w) {
      alert('Printing failed. Please allow popups for this site or use your browser print option.');
      cleanup();
      return;
    }
    w.document.open();
    w.document.write(htmlContent);
    w.document.close();
    w.focus();
    setTimeout(function () {
      try { w.print(); } catch (e) { console.error(e); w.print(); }
      setTimeout(function () { try { w.close(); } catch(e){} }, 500);
    }, 600);
  }

  // helper
  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, function (m) {
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];
    });
  }
}

/* === bind buttons (if you used .print-spec-btn + data-target/data-title) === */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.print-spec-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = this.dataset.target;
      var title = this.dataset.title || '';
      if (!target) {
        console.warn('print button missing data-target', this);
        return;
      }
      printSpecIframe(target, title);
    });
  });
});
</script>


</body>
</html>
