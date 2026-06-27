<?php
define('PAGE_TITLE', 'Fees & Finance');
require_once '../config/session.php';
require_once '../config/app.php';
require_once '../config/data.php';
require_once '../includes/icons.php';
requireLogin();

$dp      = new DataProvider();
$kpis    = $dp->getFinanceKpis();
$filter  = $_GET['status'] ?? '';
$invoices = $dp->getInvoices($filter);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_invoice') {
    if ($dp->addInvoice($_POST)) { $msg = 'success'; }
    else { $msg = 'demo'; }
}

$statusColors = ['Paid'=>'b-green','Pending'=>'b-amber','Overdue'=>'b-red','Sent'=>'b-indigo','Draft'=>'b-muted'];

include '../includes/header.php';
include '../includes/sidebar.php';
?>
<div class="main">
<?php include '../includes/topbar.php'; ?>
<main class="page">

  <?php if($msg==='success'): ?><div class="alert alert-green"><?= icon('check-circle',16) ?><p>Fee receipt created successfully.</p></div>
  <?php elseif($msg==='demo'): ?><div class="alert alert-amber"><?= icon('alert',16) ?><p><span>Demo mode:</span> Connect a database to save real records.</p></div><?php endif; ?>

  <div class="page-header">
    <div><h1><?= icon('dollar',22) ?> Fees & Finance</h1><p>Student fee collection, expenses, and financial reporting</p></div>
    <div class="page-actions">
      <button class="btn btn-secondary btn-sm" onclick="showToast('Exporting report...','info')"><?= icon('download',14) ?> Export</button>
      <button class="btn btn-primary" onclick="openModal('addInvModal')"><?= icon('plus',14) ?> New Fee Receipt</button>
    </div>
  </div>

  <div class="kpi-grid mb-20">
    <?php
    $kpiDefs=[
      ['Fee Collected',compact_money($kpis['revenue']),'dollar','indigo','up','+11.8%'],
      ['Total Expenses',compact_money($kpis['expenses']),'layers','red','down','+4.2%'],
      ['Net Budget',compact_money($kpis['profit']),'trend-up','green','up','+24.1%'],
      ['Overdue Fees',$kpis['overdue'].' students','alert','amber','down','-2 this week'],
    ];
    foreach($kpiDefs as [$lbl,$val,$ico,$col,$dir,$chg]):
    ?>
    <div class="card kpi">
      <div class="kpi-top">
        <span class="kpi-label"><?= $lbl ?></span>
        <div class="kpi-icon <?= $col ?>"><?= icon($ico,17) ?></div>
      </div>
      <div class="kpi-value" style="font-size:22px"><?= $val ?></div>
      <div class="kpi-footer">
        <span class="kpi-change <?= $dir ?>"><?= icon("trend-$dir",12) ?> <?= $chg ?></span>
        <span class="kpi-since">vs last month</span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="charts-row mb-20">
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Fee Collection Trend</div><div class="card-subtitle">12-month rolling</div></div>
        <div class="pill-group">
          <div class="pill active">Collection</div>
          <div class="pill" onclick="showToast('Budget view coming soon','info')">Budget</div>
        </div>
      </div>
      <div class="chart-wrap"><canvas id="cashFlowChart" height="260"></canvas></div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title">Fee Status</div></div>
      <div class="chart-wrap"><canvas id="invoiceStatusChart" height="200"></canvas></div>
      <div style="padding:0 20px 20px">
        <?php
        $statSummary=[['Paid',count(array_filter($invoices,fn($i)=>$i['status']==='Paid')),'green'],['Pending',count(array_filter($invoices,fn($i)=>$i['status']==='Pending')),'amber'],['Overdue',$kpis['overdue'],'red'],['Draft',count(array_filter($invoices,fn($i)=>$i['status']==='Draft')),'muted']];
        foreach($statSummary as [$lbl,$cnt,$col]):
        ?>
        <div class="stat-row">
          <div class="flex gap-8 items-center">
            <div style="width:8px;height:8px;border-radius:50%;background:var(--<?= $col ?>)"></div>
            <span class="stat-label"><?= $lbl ?></span>
          </div>
          <span class="stat-val"><?= $cnt ?> students</span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-title"><?= icon('list',15) ?> Fee Records</div>
      <div class="flex gap-8 flex-wrap">
        <div class="pill-group">
          <?php foreach(['','Paid','Pending','Overdue','Sent','Draft'] as $st): ?>
          <a href="?status=<?= $st ?>" class="pill <?= $filter===$st?'active':'' ?>"><?= $st?:' All' ?></a>
          <?php endforeach; ?>
        </div>
        <button class="btn btn-primary btn-sm" onclick="openModal('addInvModal')"><?= icon('plus',13) ?> New</button>
      </div>
    </div>
    <div class="table-outer">
      <table class="dt">
        <thead><tr><th>Receipt #</th><th>Student</th><th>Amount</th><th>Due Date</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php if(empty($invoices)): ?>
        <tr><td colspan="6"><div class="empty"><?= icon('dollar',36) ?><p>No fee records found.</p></div></td></tr>
        <?php else: foreach($invoices as $inv): $sc=$statusColors[$inv['status']]??'b-muted'; $overdue=($inv['status']==='Overdue'||($inv['status']==='Pending'&&strtotime($inv['due_date'])<time())); ?>
        <tr>
          <td class="td-mono"><?= htmlspecialchars($inv['invoice_no']) ?></td>
          <td class="td-main"><?= htmlspecialchars($inv['client_name']) ?></td>
          <td class="font-bold text-1"><?= money($inv['amount']) ?></td>
          <td class="<?= $overdue?'text-red font-semibold':'text-2' ?>"><?= date('M j, Y',strtotime($inv['due_date'])) ?></td>
          <td><span class="badge <?= $sc ?>"><?= htmlspecialchars($inv['status']) ?></span></td>
          <td>
            <div class="flex gap-4">
              <?php if($inv['status']==='Pending'||$inv['status']==='Sent'): ?>
              <button class="btn btn-xs btn-primary" onclick="showToast('Marked as Paid','success')"><?= icon('check',13) ?> Mark Paid</button>
              <?php endif; ?>
              <button class="btn btn-xs btn-ghost" onclick="showToast('Sending reminder...','info')"><?= icon('send',13) ?></button>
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

<div class="modal-overlay" id="addInvModal">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">New Fee Receipt</h3>
      <button class="modal-close" onclick="closeModal('addInvModal')"><?= icon('x',16) ?></button>
    </div>
    <form method="POST" data-validate>
      <input type="hidden" name="action" value="add_invoice">
      <div class="form-group mb-12"><label class="form-label">Student Name *</label><input type="text" name="client_name" class="form-control" required placeholder="Aisha Patel — Grade 11"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Amount ($) *</label><input type="number" step="0.01" name="amount" class="form-control" required placeholder="8500.00"></div>
        <div class="form-group"><label class="form-label">Due Date *</label><input type="date" name="due_date" class="form-control" required value="<?= date('Y-m-d',strtotime('+30 days')) ?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="Draft">Draft</option><option value="Sent">Send Now</option><option value="Pending">Pending</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Fee Type</label><input type="text" name="notes" class="form-control" placeholder="Annual Tuition, Exam Fee…"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('addInvModal')">Cancel</button>
        <button type="submit" class="btn btn-primary"><?= icon('plus',14) ?> Create Receipt</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded',()=>{
  const g='rgba(255,255,255,0.04)';
  Chart.defaults.color='#71717a';Chart.defaults.font.family='Inter,sans-serif';Chart.defaults.font.size=12;
  const months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  const feeIn=[420,560,498,612,641,684,720,755,690,810,782,847];
  const expenses=[280,310,298,325,334,348,362,375,340,390,372,400];
  new Chart(document.getElementById('cashFlowChart'),{
    type:'line',
    data:{labels:months,datasets:[
      {label:'Fee Collected',data:feeIn,borderColor:'rgba(99,102,241,1)',backgroundColor:'rgba(99,102,241,0.1)',fill:true,tension:0.4,pointRadius:4,pointHoverRadius:6},
      {label:'Expenses',data:expenses,borderColor:'rgba(239,68,68,0.7)',backgroundColor:'rgba(239,68,68,0.05)',fill:true,tension:0.4,pointRadius:4,pointHoverRadius:6}
    ]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',align:'end',labels:{boxWidth:10,borderRadius:3}}},
      scales:{x:{grid:{color:g},border:{dash:[4]}},y:{grid:{color:g},border:{dash:[4]},ticks:{callback:v=>'$'+v+'K'}}}}
  });
  new Chart(document.getElementById('invoiceStatusChart'),{
    type:'doughnut',
    data:{labels:['Paid','Pending','Overdue','Draft'],
      datasets:[{data:[48,22,12,6],backgroundColor:['rgba(34,197,94,0.8)','rgba(245,158,11,0.7)','rgba(239,68,68,0.7)','rgba(82,82,91,0.5)'],borderWidth:0}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},cutout:'65%'}
  });
});
</script>
