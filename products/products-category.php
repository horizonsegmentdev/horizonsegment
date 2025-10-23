<?php
// products-category.php
include 'header.php';

// --- Minimal product list (keep in sync with your main products array or include a shared file) ---
$products = [
  ['id'=>'hs-90a','title'=>'HS-90A','category'=>'Portable','image'=>'../assets/products/hs-90a.png','short'=>'Pick up to 4+ gases','price'=>'₦850,000','detail'=>'Rugged multi-gas handheld detector with long runtime and data logging.'],
  ['id'=>'hs-bh4as','title'=>'HS-BH4AS','category'=>'Portable','image'=>'../assets/products/hs-bh4as.png','short'=>'CO₂, H₂S, O₂, EX detection','price'=>'₦850,000','detail'=>'Compact detector with interchangeable sensors and calibration support.'],
  ['id'=>'hs-k100','title'=>'HS-K100','category'=>'Portable','image'=>'../assets/products/hs-k100.png','short'=>'CNG & LPG detection','price'=>'₦450,000','detail'=>'Specialized CNG/LPG portable detector with flexible probe.'],

  ['id'=>'hs-dx401','title'=>'HS-DX401','category'=>'Fixed','image'=>'../assets/products/hs-dx401.png','short'=>'Multi-gas fixed detector','price'=>'₦1,500,000','detail'=>'Wall-mounted fixed detector for permanent multi-gas monitoring.'],
  ['id'=>'hs-dx401-2','title'=>'HS-DX401 (EX)','category'=>'Fixed','image'=>'../assets/products/hs-dx401-2.png','short'=>'CO₂, H₂S, O₂, EX detection','price'=>'₦1,500,000','detail'=>'Explosion-proof variant for hazardous areas.'],
  ['id'=>'hs-bh60','title'=>'HS-BH60','category'=>'Fixed','image'=>'../assets/products/hs-bh60.png','short'=>'CNG & LPG detection','price'=>'₦1,200,000','detail'=>'Fixed CNG/LPG detector with relay outputs.'],

  ['id'=>'rs485','title'=>'RS485 Control Panel','category'=>'Smart','image'=>'../assets/products/rs485.png','short'=>'Digital gas control panel up to 8-port','price'=>'from ₦450,000','detail'=>'8-port digital control with alarm and remote monitoring.'],
  ['id'=>'hs-sk042','title'=>'HS-SK042','category'=>'Smart','image'=>'../assets/products/hs-sk042.png','short'=>'Explosion-proof industrial smoke sensor','price'=>'from ₦100,000','detail'=>'Approved for hazardous zones; high-sensitivity smoke detection.'],
  ['id'=>'hs-ba20','title'=>'HS-BA20','category'=>'Smart','image'=>'../assets/products/hs-ba20.png','short'=>'High-decibel fire alarm','price'=>'from ₦100,000','detail'=>'High-decibel output for industrial alarm systems.'],

  ['id'=>'hs-cpf038','title'=>'HS-CPF038','category'=>'Suppression','image'=>'../assets/products/hs-cpf038.png','short'=>'2 Zone Fire Alarm Panel','price'=>'from ₦500,000','detail'=>'2-zone intelligent fire alarm control panel.'],
  ['id'=>'hs-gc405','title'=>'HS-GC405','category'=>'Suppression','image'=>'../assets/products/hs-gc405.png','short'=>'CO₂ Gas Cylinder','price'=>'from ₦450,000','detail'=>'Industrial CO₂ cylinders and mounting kits.'],
  ['id'=>'hs-fp134','title'=>'HS-FP134','category'=>'Suppression','image'=>'../assets/products/hs-fp134.png','short'=>'Fire Pump Set (250 GPM)','price'=>'from ₦17,000,000','detail'=>'Electric/Diesel jockey pump packages for firewater systems.'],
];

// choose category label from query (sanitize)
$catLabel = isset($_GET['cat']) ? trim($_GET['cat']) : 'All';
$catLabelSafe = htmlspecialchars($catLabel, ENT_QUOTES, 'UTF-8');

// find matching internal category keys (mapping used earlier in main page)
$map = [
  'Portable Gas Detectors' => 'Portable',
  'Fixed Gas Detectors' => 'Fixed',
  'Smart Protection Suite' => 'Smart',
  'Fire Suppression Systems' => 'Suppression'
];

$internalKey = isset($map[$catLabel]) ? $map[$catLabel] : null;

// filter products
$filtered = [];
if ($internalKey) {
  foreach ($products as $p) {
    if (isset($p['category']) && strcasecmp($p['category'], $internalKey) === 0) $filtered[] = $p;
  }
} else {
  // fallback: show all if unknown category
  $filtered = $products;
}
?>

<section class="page-hero py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <small class="eyebrow text-uppercase text-muted">Products</small>
        <h1 class="fw-bold mt-2"><?php echo $catLabelSafe; ?></h1>
        <p class="text-muted">Browse the full range of <?php echo $catLabelSafe; ?>. Click any product for details or to request a quote.</p>
      </div>
      <div>
        <a href="index.php#catalog" class="btn btn-outline-secondary">Back to Catalog</a>
      </div>
    </div>
  </div>
</section>

<section class="products-list py-4">
  <div class="container">
    <?php if (empty($filtered)): ?>
      <div class="alert alert-info">No products found for <?php echo $catLabelSafe; ?>.</div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($filtered as $p): ?>
          <div class="col-lg-4 col-md-6">
            <div class="card product-detail-card h-100 shadow-sm border-0">
              <div class="product-detail-img" style="background-image:url('<?php echo htmlspecialchars($p['image']); ?>')"></div>
              <div class="card-body">
                <h5 class="product-title"><?php echo htmlspecialchars($p['title']); ?></h5>
                <p class="product-short text-muted mb-2"><?php echo htmlspecialchars($p['short']); ?></p>
                <div class="d-flex align-items-center justify-content-between">
                  <div class="product-price text-primary fw-bold"><?php echo htmlspecialchars($p['price']); ?></div>
                  <div>
                    <a style="background-color: #F12F20;
  color: #FFFFFF;
  font-family: 'Montserrat', sans-serif;
  font-weight: 600;
  text-transform: uppercase;
  padding: 12px 24px;
  border-radius: 8px;
  transition: background-color 0.3s ease;"  href="../request-for-quote?product=<?php echo urlencode($p['title']); ?>" class="btn btn-cta btn-sm">Request Quote</a>
                    <button class="btn btn-outline-secondary btn-sm ms-2 btn-detail" data-detail="<?php echo htmlspecialchars($p['detail']); ?>" data-title="<?php echo htmlspecialchars($p['title']); ?>" data-image="<?php echo htmlspecialchars($p['image']); ?>">View</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Modal for product quick view -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-body p-0">
        <div class="row g-0">
          <div class="col-md-6">
            <div id="modalImg" style="height:100%; background-size:contain; background-repeat:no-repeat; background-position:center; min-height:320px;"></div>
          </div>
          <div class="col-md-6 p-4">
            <h4 id="modalTitle"></h4>
            <p id="modalDesc" class="text-muted"></p>
            <div class="mt-3">
              <a style="background-color: #F12F20;
  color: #FFFFFF;
  font-family: 'Montserrat', sans-serif;
  font-weight: 600;
  text-transform: uppercase;
  padding: 12px 24px;
  border-radius: 8px;
  transition: background-color 0.3s ease;"  id="modalQuote" href="#" class="btn btn-cta">Request Quote</a>
              <button class="btn btn-outline-secondary ms-2" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script>
document.addEventListener('DOMContentLoaded', function(){
  const modal = new bootstrap.Modal(document.getElementById('productModal'));
  document.querySelectorAll('.btn-detail').forEach(btn=>{
    btn.addEventListener('click', function(){
      const title = this.dataset.title || '';
      const detail = this.dataset.detail || '';
      const img = this.dataset.image || '';
      document.getElementById('modalTitle').textContent = title;
      document.getElementById('modalDesc').textContent = detail;
      document.getElementById('modalImg').style.backgroundImage = 'url('+img+')';
      document.getElementById('modalQuote').href = '../request-for-quote?product=' + encodeURIComponent(title);
      modal.show();
    });
  });
});
</script>

<?php include 'footer.php'; ?>
