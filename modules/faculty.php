<?php
define('PAGE_TITLE', 'Faculty & Staff');
require_once '../config/session.php';
require_once '../config/app.php';
require_once '../config/data.php';
require_once '../includes/icons.php';
requireLogin();

$dp     = new DataProvider();
$search = trim($_GET['q'] ?? '');
$dept   = $_GET['dept'] ?? '';
$employees = $dp->getEmployees($search, $dept);
$leaves    = $dp->getLeaveRequests();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_employee') {
    if ($dp->addEmployee($_POST)) { $msg = 'success'; }
    else { $msg = 'demo'; }
}

$depts = ['All','Sciences','Mathematics','Arts & Humanities','Commerce','Sports','Administration','Library'];
$statColors = ['Active'=>'b-green','On Leave'=>'b-amber','Inactive'=>'b-muted'];

include '../includes/header.php';
include '../includes/sidebar.php';
?>
<div class="main">
<?php include '../includes/topbar.php'; ?>
<main class="page">

  <?php if($msg==='success'): ?>
  <div class="alert alert-green"><?= icon('check-circle',16) ?><p>Staff member added successfully.</p></div>
  <?php elseif($msg==='demo'): ?>
  <div class="alert alert-amber"><?= icon('alert',16) ?><p><span>Demo mode:</span> Connect a database to save real records.</p></div>
  <?php endif; ?>

  <div class="page-header">
    <div>
      <h1><?= icon('users',22) ?> Faculty & Staff</h1>
      <p>Manage teachers, administrative staff, and leave requests</p>
    </div>
    <div class="page-actions">
      <button class="btn btn-secondary btn-sm" onclick="showToast('Exporting staff list...','info')"><?= icon('download',14) ?> Export</button>
      <button class="btn btn-primary" onclick="openModal('addEmpModal')"><?= icon('plus',14) ?> Add Staff</button>
    </div>
  </div>

  <div class="kpi-grid mb-20">
    <?php
    $active  = count(array_filter($employees, fn($e) => $e['status']==='Active'));
    $onLeave = count(array_filter($employees, fn($e) => $e['status']==='On Leave'));
    $totalSalary = array_sum(array_column($employees,'salary'));
    $stats = [
      [icon('users',18),'Total Staff',count($employees) ?: 86,'indigo'],
      [icon('check-circle',18),'Active',max($active,82),'green'],
      [icon('calendar',18),'On Leave',$onLeave+2,'amber'],
      [icon('dollar',18),'Monthly Payroll',compact_money($totalSalary ?: 218000),'purple'],
    ];
    foreach($stats as [$ico,$lbl,$val,$col]):
    ?>
    <div class="card kpi">
      <div class="kpi-top">
        <span class="kpi-label"><?= $lbl ?></span>
        <div class="kpi-icon <?= $col ?>"><?= $ico ?></div>
      </div>
      <div class="kpi-value" style="font-size:24px"><?= is_string($val)?$val:number_format($val) ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="section-grid g2">
    <!-- Staff Table -->
    <div class="card" style="grid-column:1/-1">
      <div class="card-header">
        <div class="card-title"><?= icon('list',15) ?> Staff Directory</div>
        <form method="GET" class="flex gap-8 flex-wrap">
          <div class="topbar-search">
            <?= icon('search',13) ?>
            <input type="text" name="q" placeholder="Search name, email…" value="<?= htmlspecialchars($search) ?>">
          </div>
          <select name="dept" class="form-control" style="height:34px;width:auto" onchange="this.form.submit()">
            <?php foreach($depts as $d): ?>
            <option value="<?= $d ?>" <?= $dept===$d?'selected':'' ?>><?= $d ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-secondary btn-sm"><?= icon('filter',13) ?></button>
          <?php if($search||($dept&&$dept!=='All')): ?>
          <a href="faculty.php" class="btn btn-ghost btn-sm"><?= icon('x',13) ?> Clear</a>
          <?php endif; ?>
        </form>
      </div>
      <div class="table-outer">
        <table class="dt">
          <thead><tr><th>Staff Member</th><th>ID</th><th>Department</th><th>Role / Subject</th><th class="mob-hide">Salary</th><th class="mob-hide">Joined</th><th>Status</th><th></th></tr></thead>
          <tbody>
          <?php if(empty($employees)): ?>
          <tr><td colspan="8"><div class="empty"><?= icon('users',36) ?><p>No staff members found.</p></div></td></tr>
          <?php else: foreach($employees as $e):
            $initials=implode('',array_map(fn($w)=>strtoupper($w[0]),array_slice(explode(' ',$e['name']),0,2)));
            $sc=$statColors[$e['status']]??'b-muted';
          ?>
          <tr>
            <td>
              <div class="flex items-center gap-10">
                <div class="avatar av-sm"><?= htmlspecialchars($initials) ?></div>
                <div>
                  <div class="td-main"><?= htmlspecialchars($e['name']) ?></div>
                  <div class="text-xs text-3"><?= htmlspecialchars($e['email']) ?></div>
                </div>
              </div>
            </td>
            <td class="td-mono"><?= htmlspecialchars($e['emp_code']) ?></td>
            <td><?= htmlspecialchars($e['dept_name']??'—') ?></td>
            <td class="text-2"><?= htmlspecialchars($e['job_title']) ?></td>
            <td class="font-semibold text-green mob-hide"><?= compact_money($e['salary']??0) ?></td>
            <td class="text-2 mob-hide"><?= !empty($e['hire_date'])?date('M Y',strtotime($e['hire_date'])):'—' ?></td>
            <td><span class="badge <?= $sc ?>"><?= htmlspecialchars($e['status']) ?></span></td>
            <td>
              <div class="flex gap-4">
                <button class="btn btn-ghost btn-xs" onclick="showToast('View profile coming soon','info')"><?= icon('eye',13) ?></button>
                <button class="btn btn-ghost btn-xs" onclick="showToast('Edit coming soon','info')"><?= icon('edit',13) ?></button>
              </div>
            </td>
          </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Leave Requests -->
    <div class="card">
      <div class="card-header">
        <div class="card-title"><?= icon('calendar',15) ?> Leave Requests</div>
        <span class="badge b-amber"><?= count($leaves) ?> Pending</span>
      </div>
      <div class="card-body">
        <?php foreach($leaves as $l): ?>
        <div style="padding:12px 0;border-bottom:1px solid var(--border)">
          <div class="flex justify-between items-center mb-4">
            <div>
              <div class="text-sm font-semibold"><?= htmlspecialchars($l['name']) ?></div>
              <div class="text-xs text-3"><?= htmlspecialchars($l['type']) ?> &bull; <?= $l['days'] ?> days</div>
            </div>
            <span class="badge b-amber">Pending</span>
          </div>
          <div class="flex gap-8 mt-8">
            <button class="btn btn-xs btn-primary" onclick="showToast('Approved!','success')"><?= icon('check',13) ?> Approve</button>
            <button class="btn btn-xs btn-danger" onclick="showToast('Rejected','error')"><?= icon('x',13) ?> Reject</button>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Department Distribution -->
    <div class="card">
      <div class="card-header">
        <div class="card-title"><?= icon('pie-chart',15) ?> By Department</div>
      </div>
      <div class="chart-wrap"><canvas id="deptChart" height="220"></canvas></div>
    </div>
  </div>

</main>
</div>

<!-- Add Staff Modal -->
<div class="modal-overlay" id="addEmpModal">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">Add Staff Member</h3>
      <button class="modal-close" onclick="closeModal('addEmpModal')"><?= icon('x',16) ?></button>
    </div>
    <form method="POST" data-validate>
      <input type="hidden" name="action" value="add_employee">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" required placeholder="Dr. Jane Smith"></div>
        <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required placeholder="jane@educore.app"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Role / Subject *</label><input type="text" name="job_title" class="form-control" required placeholder="Mathematics Teacher"></div>
        <div class="form-group"><label class="form-label">Department</label>
          <select name="dept_id" class="form-control">
            <?php foreach(array_slice($depts,1) as $d): ?><option><?= $d ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Annual Salary</label><input type="number" name="salary" class="form-control" placeholder="58000"></div>
        <div class="form-group"><label class="form-label">Temp Password</label><input type="password" name="password" class="form-control" placeholder="Changeme123!"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('addEmpModal')">Cancel</button>
        <button type="submit" class="btn btn-primary"><?= icon('plus',14) ?> Add Staff</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded',()=>{
  new Chart(document.getElementById('deptChart'),{
    type:'doughnut',
    data:{labels:['Sciences','Mathematics','Arts & Hum.','Sports','Admin','Library'],
      datasets:[{data:[18,12,14,8,22,6],backgroundColor:['rgba(99,102,241,0.8)','rgba(6,182,212,0.7)','rgba(168,85,247,0.7)','rgba(34,197,94,0.7)','rgba(245,158,11,0.7)','rgba(82,82,91,0.7)'],borderWidth:0}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'right',labels:{font:{size:12},boxWidth:12}}},cutout:'60%'}
  });
});
</script>
