<?php
define('PAGE_TITLE', 'Admissions');
require_once '../config/session.php';
require_once '../config/app.php';
require_once '../config/data.php';
require_once '../includes/icons.php';
requireLogin();

$dp    = new DataProvider();
$deals = $dp->getDeals();

$pipeline = ['Inquiry'=>[],'Applied'=>[],'Assessment'=>[],'Interview'=>[],'Offered'=>[],'Enrolled'=>[]];
foreach($deals as $d) {
    $stage = $d['stage'] ?? 'Inquiry';
    if(isset($pipeline[$stage])) $pipeline[$stage][] = $d;
}

$totalApplications = count($deals);
$enrolled   = array_filter($deals, fn($d)=>$d['stage']==='Enrolled');
$offered    = array_filter($deals, fn($d)=>$d['stage']==='Offered'||$d['stage']==='Enrolled');
$convRate   = $totalApplications ? round(count($enrolled)/$totalApplications*100) : 0;

$stageColors =['Inquiry'=>'b-muted','Applied'=>'b-indigo','Assessment'=>'b-cyan','Interview'=>'b-purple','Offered'=>'b-amber','Enrolled'=>'b-green'];
$stageBorders=['Inquiry'=>'var(--text-4)','Applied'=>'var(--accent)','Assessment'=>'var(--cyan)','Interview'=>'var(--purple)','Offered'=>'var(--amber)','Enrolled'=>'var(--green)'];

include '../includes/header.php';
include '../includes/sidebar.php';
?>
<div class="main">
<?php include '../includes/topbar.php'; ?>
<main class="page">

  <div class="page-header">
    <div><h1><?= icon('target',22) ?> Admissions</h1><p>Student applications, pipeline, and enrollment tracking</p></div>
    <div class="page-actions">
      <button class="btn btn-secondary btn-sm" onclick="showToast('Exporting applications...','info')"><?= icon('download',14) ?> Export</button>
      <button class="btn btn-primary" onclick="openModal('addDealModal')"><?= icon('plus',14) ?> Add Application</button>
    </div>
  </div>

  <div class="kpi-grid mb-20">
    <?php foreach([
      ['Total Applications',$totalApplications,'users','indigo'],
      ['In Pipeline',$totalApplications-count($enrolled),'activity','amber'],
      ['Enrolled',count($enrolled),'check-circle','green'],
      ['Conversion Rate',$convRate.'%','trend-up','purple'],
    ] as [$lbl,$val,$ico,$col]): ?>
    <div class="card kpi">
      <div class="kpi-top">
        <span class="kpi-label"><?= $lbl ?></span>
        <div class="kpi-icon <?= $col ?>"><?= icon($ico,17) ?></div>
      </div>
      <div class="kpi-value" style="font-size:22px"><?= $val ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Admission Pipeline Kanban -->
  <div class="card mb-20">
    <div class="card-header">
      <div class="card-title"><?= icon('layers',15) ?> Admission Pipeline</div>
      <div class="pill-group">
        <div class="pill active">Kanban</div>
        <div class="pill" onclick="document.getElementById('appTable').scrollIntoView({behavior:'smooth'})">Table</div>
      </div>
    </div>
    <div style="padding:16px;overflow-x:auto">
      <div class="kanban">
        <?php foreach($pipeline as $stageName => $stageApps):
          $border=$stageBorders[$stageName];
          $sc=$stageColors[$stageName];
        ?>
        <div class="kanban-col">
          <div class="kanban-col-head">
            <div class="flex justify-between items-center">
              <span class="badge <?= $sc ?>"><?= $stageName ?></span>
              <span class="text-xs text-3"><?= count($stageApps) ?></span>
            </div>
          </div>
          <?php foreach($stageApps as $app): ?>
          <div class="kanban-card" style="border-left-color:<?= $border ?>" onclick="showToast('Application details coming soon','info')">
            <div class="kanban-card-company"><?= htmlspecialchars($app['company']??'Unknown') ?></div>
            <div class="kanban-card-contact"><?= htmlspecialchars($app['contact_name']??'') ?></div>
            <div class="kanban-card-value" style="font-size:12px;color:var(--text-2)"><?= money($app['value']) ?> fee</div>
            <div class="kanban-card-bar">
              <div style="height:3px;border-radius:3px;background:<?= $border ?>;width:<?= $app['probability']??50 ?>%"></div>
            </div>
            <div class="text-xs text-3 mt-4"><?= $app['probability']??50 ?>% likelihood</div>
          </div>
          <?php endforeach; ?>
          <?php if(empty($stageApps)): ?>
          <div style="border:1px dashed var(--border);border-radius:6px;padding:16px;text-align:center">
            <div class="text-xs text-3">No applications</div>
          </div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Applications Table -->
  <div class="card" id="appTable">
    <div class="card-header">
      <div class="card-title"><?= icon('list',15) ?> All Applications</div>
      <button class="btn btn-primary btn-sm" onclick="openModal('addDealModal')"><?= icon('plus',13) ?> New Application</button>
    </div>
    <div class="table-outer">
      <table class="dt">
        <thead><tr><th>Student</th><th>Parent / Guardian</th><th>Fee</th><th>Stage</th><th>Likelihood</th><th></th></tr></thead>
        <tbody>
        <?php foreach($deals as $d): $sc=$stageColors[$d['stage']]??'b-muted'; ?>
        <tr>
          <td class="td-main"><?= htmlspecialchars($d['company']??'—') ?></td>
          <td class="text-2"><?= htmlspecialchars($d['contact_name']??'—') ?></td>
          <td class="font-bold text-1"><?= money($d['value']) ?></td>
          <td><span class="badge <?= $sc ?>"><?= htmlspecialchars($d['stage']) ?></span></td>
          <td>
            <div class="flex items-center gap-8">
              <div class="progress" style="width:80px"><div class="progress-bar prog-indigo" data-w="<?= $d['probability'] ?>%"></div></div>
              <span class="text-xs text-2"><?= $d['probability'] ?>%</span>
            </div>
          </td>
          <td>
            <div class="flex gap-4">
              <button class="btn btn-xs btn-ghost" onclick="showToast('Opening application...','info')"><?= icon('eye',13) ?></button>
              <button class="btn btn-xs btn-ghost" onclick="showToast('Edit coming soon','info')"><?= icon('edit',13) ?></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</main>
</div>

<div class="modal-overlay" id="addDealModal">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">New Application</h3>
      <button class="modal-close" onclick="closeModal('addDealModal')"><?= icon('x',16) ?></button>
    </div>
    <form data-validate>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Student Name *</label><input type="text" class="form-control" required placeholder="Arjun Mehta"></div>
        <div class="form-group"><label class="form-label">Applying for Grade</label>
          <select class="form-control">
            <?php for($g=1;$g<=12;$g++): ?><option>Grade <?= $g ?></option><?php endfor; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Parent / Guardian *</label><input type="text" class="form-control" required placeholder="Mr. Ravi Mehta"></div>
        <div class="form-group"><label class="form-label">Stage</label>
          <select class="form-control"><?php foreach(array_keys($pipeline) as $s): ?><option><?= $s ?></option><?php endforeach; ?></select>
        </div>
      </div>
      <div class="form-group mb-12"><label class="form-label">Notes</label><textarea class="form-control" rows="2" placeholder="Any special requirements or notes..."></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('addDealModal')">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="showToast('Connect a database to save applications','info');closeModal('addDealModal')"><?= icon('plus',14) ?> Add Application</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
