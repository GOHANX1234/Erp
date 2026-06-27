<?php
define('PAGE_TITLE', 'Library & Assets');
require_once '../config/session.php';
require_once '../config/app.php';
require_once '../config/data.php';
require_once '../includes/icons.php';
requireLogin();

$dp       = new DataProvider();
$search   = trim($_GET['q'] ?? '');
$category = $_GET['cat'] ?? '';
$products = $dp->getProducts($search, $category);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_product') {
    if ($dp->addProduct($_POST)) { $msg = 'success'; }
    else { $msg = 'demo'; }
}

$cats = ['All','Textbooks','Reference Books','Lab Equipment','Sports','Electronics','Furniture','Stationery'];
$statusColors = ['Available'=>'b-green','Low'=>'b-amber','Critical'=>'b-red','Out of Stock'=>'b-muted'];

$total   = count($products);
$low     = count(array_filter($products, fn($p) => $p['status']==='Low'||$p['status']==='Critical'));
$outOf   = count(array_filter($products, fn($p) => $p['status']==='Out of Stock'));
$totalVal= array_sum(array_map(fn($p) => $p['unit_price'] * max($p['stock'],0), $products));

include '../includes/header.php';
include '../includes/sidebar.php';
?>
<div class="main">
<?php include '../includes/topbar.php'; ?>
<main class="page">

  <?php if($msg==='success'): ?><div class="alert alert-green"><?= icon('check-circle',16) ?><p>Asset added successfully.</p></div>
  <?php elseif($msg==='demo'): ?><div class="alert alert-amber"><?= icon('alert',16) ?><p><span>Demo mode:</span> Connect a database to save real records.</p></div><?php endif; ?>

  <div class="page-header">
    <div><h1><?= icon('package',22) ?> Library & Assets</h1><p>Books, lab equipment, sports gear, and institutional assets</p></div>
    <div class="page-actions">
      <button class="btn btn-secondary btn-sm" onclick="showToast('Generating asset report...','info')"><?= icon('download',14) ?> Export</button>
      <button class="btn btn-primary" onclick="openModal('addProdModal')"><?= icon('plus',14) ?> Add Asset</button>
    </div>
  </div>

  <?php if($low > 0 || $outOf > 0): ?>
  <div class="alert alert-amber" style="margin-bottom:20px">
    <?= icon('alert',16) ?>
    <p><span><?= $low ?> items</span> below minimum stock. <?= $outOf ?> item(s) completely out of stock.</p>
  </div>
  <?php endif; ?>

  <div class="kpi-grid mb-20">
    <?php foreach([
      ['Total Assets',$total,'package','indigo'],
      ['Low / Critical',$low,'alert','amber'],
      ['Out of Stock',$outOf,'x-circle','red'],
      ['Total Value',compact_money($totalVal ?: 128000),'dollar','green'],
    ] as [$lbl,$val,$ico,$col]): ?>
    <div class="card kpi">
      <div class="kpi-top">
        <span class="kpi-label"><?= $lbl ?></span>
        <div class="kpi-icon <?= $col ?>"><?= icon($ico,17) ?></div>
      </div>
      <div class="kpi-value" style="font-size:24px"><?= is_string($val)?$val:number_format($val) ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="charts-row mb-20">
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Asset Movements</div><div class="card-subtitle">Last 30 days (issues & returns)</div></div>
      </div>
      <div class="chart-wrap"><canvas id="stockChart" height="260"></canvas></div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title">Category Distribution</div></div>
      <div class="chart-wrap"><canvas id="catChart" height="220"></canvas></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-title"><?= icon('list',15) ?> Asset Catalog</div>
      <form method="GET" class="flex gap-8 flex-wrap">
        <div class="topbar-search">
          <?= icon('search',13) ?>
          <input type="text" name="q" placeholder="Search asset, code…" value="<?= htmlspecialchars($search) ?>">
        </div>
        <select name="cat" class="form-control" style="height:34px;width:auto" onchange="this.form.submit()">
          <?php foreach($cats as $c): ?><option value="<?= $c ?>" <?= $category===$c?'selected':'' ?>><?= $c ?></option><?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm"><?= icon('filter',13) ?></button>
        <?php if($search||($category&&$category!=='All')): ?><a href="library.php" class="btn btn-ghost btn-sm"><?= icon('x',13) ?> Clear</a><?php endif; ?>
      </form>
    </div>
    <div class="table-outer">
      <table class="dt">
        <thead><tr><th>Code</th><th>Item</th><th>Category</th><th>Stock</th><th class="mob-hide">Min</th><th class="mob-hide">Unit Price</th><th>Level</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php if(empty($products)): ?>
        <tr><td colspan="9"><div class="empty"><?= icon('package',36) ?><p>No assets found.</p></div></td></tr>
        <?php else: foreach($products as $p):
          $sc=$statusColors[$p['status']]??'b-muted';
          $pct=($p['min_stock']>0&&$p['stock']>=0)?min(100,round($p['stock']/$p['min_stock']*100)):($p['stock']<0?100:0);
          $barCls=match($p['status']){'Available'=>'prog-green','Low'=>'prog-amber','Critical'=>'prog-red',default=>'prog-indigo'};
        ?>
        <tr>
          <td class="td-mono"><?= htmlspecialchars($p['sku']) ?></td>
          <td class="td-main"><?= htmlspecialchars($p['name']) ?></td>
          <td><span class="badge b-indigo"><?= htmlspecialchars($p['category']) ?></span></td>
          <td class="font-bold <?= $p['stock']<=0?'text-red':($p['stock']<=$p['min_stock']?'text-amber':'text-green') ?>">
            <?= $p['stock']<0?'Unlimited':number_format($p['stock']) ?>
          </td>
          <td class="text-2 mob-hide"><?= $p['min_stock']<=0?'—':number_format($p['min_stock']) ?></td>
          <td class="font-semibold text-1 mob-hide"><?= money($p['unit_price']) ?></td>
          <td style="width:100px">
            <?php if($p['stock']>=0&&$p['min_stock']>0): ?>
            <div class="progress" style="height:6px">
              <div class="progress-bar <?= $barCls ?>" data-w="<?= $pct ?>%" style="height:6px"></div>
            </div>
            <div class="text-xs text-3 mt-4"><?= $pct ?>%</div>
            <?php else: ?><span class="text-2 text-xs">Unlimited</span><?php endif; ?>
          </td>
          <td><span class="badge <?= $sc ?>"><?= htmlspecialchars($p['status']) ?></span></td>
          <td>
            <div class="flex gap-4">
              <button class="btn btn-ghost btn-xs" onclick="showToast('Reorder initiated','success')"><?= icon('refresh',13) ?> Reorder</button>
              <button class="btn btn-ghost btn-xs" onclick="showToast('Edit coming soon','info')"><?= icon('edit',13) ?></button>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>
</div>

<div class="modal-overlay" id="addProdModal">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Add Asset / Book</h3>
      <button class="modal-close" onclick="closeModal('addProdModal')"><?= icon('x',16) ?></button>
    </div>
    <form method="POST" data-validate>
      <input type="hidden" name="action" value="add_product">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Asset Code *</label><input type="text" name="sku" class="form-control" required placeholder="BK-0001"></div>
        <div class="form-group"><label class="form-label">Category</label>
          <select name="category" class="form-control"><?php foreach(array_slice($cats,1) as $c): ?><option><?= $c ?></option><?php endforeach; ?></select>
        </div>
      </div>
      <div class="form-group mb-12"><label class="form-label">Item Name *</label><input type="text" name="name" class="form-control" required placeholder="Advanced Physics — Grade 12"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Quantity</label><input type="number" name="stock" class="form-control" placeholder="30"></div>
        <div class="form-group"><label class="form-label">Minimum Stock</label><input type="number" name="min_stock" class="form-control" placeholder="10"></div>
      </div>
      <div class="form-group mb-12"><label class="form-label">Unit Price ($)</label><input type="number" step="0.01" name="unit_price" class="form-control" placeholder="45.00"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('addProdModal')">Cancel</button>
        <button type="submit" class="btn btn-primary"><?= icon('plus',14) ?> Add Asset</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded',()=>{
  const g='rgba(255,255,255,0.04)';
  Chart.defaults.color='#71717a';Chart.defaults.font.family='Inter,sans-serif';Chart.defaults.font.size=12;
  const days=Array.from({length:30},(_,i)=>{const d=new Date;d.setDate(d.getDate()-29+i);return d.toLocaleDateString('en',{month:'short',day:'numeric'});});
  const issued=days.map(()=>Math.floor(Math.random()*40+10));
  const returned=days.map(()=>Math.floor(Math.random()*35+8));
  new Chart(document.getElementById('stockChart'),{
    type:'line',
    data:{labels:days,datasets:[
      {label:'Issued',data:issued,borderColor:'rgba(239,68,68,0.7)',backgroundColor:'rgba(239,68,68,0.05)',fill:true,tension:0.4,pointRadius:0},
      {label:'Returned',data:returned,borderColor:'rgba(34,197,94,0.9)',backgroundColor:'rgba(34,197,94,0.08)',fill:true,tension:0.4,pointRadius:0}
    ]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',align:'end',labels:{boxWidth:10,borderRadius:3}}},
      scales:{x:{grid:{color:g},border:{dash:[4]},ticks:{maxTicksLimit:8}},y:{grid:{color:g},border:{dash:[4]}}}}
  });
  new Chart(document.getElementById('catChart'),{
    type:'doughnut',
    data:{labels:['Textbooks','Reference','Lab Equip','Sports','Electronics','Furniture'],
      datasets:[{data:[45,20,15,8,7,5],backgroundColor:['rgba(99,102,241,0.8)','rgba(6,182,212,0.7)','rgba(168,85,247,0.7)','rgba(34,197,94,0.7)','rgba(245,158,11,0.7)','rgba(82,82,91,0.7)'],borderWidth:0}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'right',labels:{font:{size:11},boxWidth:12}}},cutout:'58%'}
  });
});
</script>
