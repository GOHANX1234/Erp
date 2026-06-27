<?php
define('PAGE_TITLE', 'Dashboard');
require_once 'config/session.php';
require_once 'config/app.php';
require_once 'config/data.php';
require_once 'includes/icons.php';
requireLogin();

$dp    = new DataProvider();
$kpi   = $dp->getDashboardKpis();
$txns  = $dp->getRecentTransactions(8);
$chart = $dp->getRevenueChart();
$feeChange = pct_change($kpi['revenue'], $kpi['revPrev']);

include 'includes/header.php';
include 'includes/sidebar.php';
?>
<div class="main">
<?php include 'includes/topbar.php'; ?>
<main class="page">

  <div class="page-header">
    <div>
      <h1><?= icon('dashboard', 22) ?> Academic Dashboard</h1>
      <p>Welcome back! Here's your institution overview for <?= date('F Y') ?></p>
    </div>
    <div class="page-actions">
      <button class="btn btn-secondary btn-sm" onclick="showToast('Generating report...','info')"><?= icon('download', 14) ?> Export</button>
      <button class="btn btn-primary" onclick="showToast('Refreshing data...','info')"><?= icon('refresh', 14) ?> Refresh</button>
    </div>
  </div>

  <div class="kpi-grid">
    <div class="card kpi">
      <div class="kpi-top">
        <span class="kpi-label">Total Students</span>
        <div class="kpi-icon indigo"><?= icon('users', 17) ?></div>
      </div>
      <div class="kpi-value" data-count="<?= $kpi['emps'] ?>">0</div>
      <div class="kpi-footer">
        <span class="kpi-change up"><?= icon('trend-up', 12) ?> 48</span>
        <span class="kpi-since">enrolled this term</span>
      </div>
    </div>
    <div class="card kpi">
      <div class="kpi-top">
        <span class="kpi-label">Fee Collection</span>
        <div class="kpi-icon green"><?= icon('dollar', 17) ?></div>
      </div>
      <div class="kpi-value" data-count="<?= $kpi['revenue'] ?>" data-prefix="$">$0</div>
      <div class="kpi-footer">
        <span class="kpi-change <?= $feeChange >= 0 ? 'up' : 'down' ?>">
          <?= icon($feeChange >= 0 ? 'trend-up' : 'trend-down', 12) ?> <?= abs($feeChange) ?>%
        </span>
        <span class="kpi-since">vs last month</span>
      </div>
    </div>
    <div class="card kpi">
      <div class="kpi-top">
        <span class="kpi-label">Pending Fees</span>
        <div class="kpi-icon amber"><?= icon('alert', 17) ?></div>
      </div>
      <div class="kpi-value" data-count="<?= $kpi['orders'] ?>">0</div>
      <div class="kpi-footer">
        <span class="kpi-change neu"><?= icon('clock', 12) ?></span>
        <span class="kpi-since">awaiting payment</span>
      </div>
    </div>
    <div class="card kpi">
      <div class="kpi-top">
        <span class="kpi-label">Faculty & Staff</span>
        <div class="kpi-icon purple"><?= icon('briefcase', 17) ?></div>
      </div>
      <div class="kpi-value" data-count="86">0</div>
      <div class="kpi-footer">
        <span class="kpi-change up"><?= icon('trend-up', 12) ?> 3</span>
        <span class="kpi-since">new this month</span>
      </div>
    </div>
  </div>

  <div class="charts-row">
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Fee Collection vs Expenses</div><div class="card-subtitle">6-month overview</div></div>
        <div class="pill-group">
          <div class="pill active">6M</div>
          <div class="pill" onclick="showToast('Extended range coming soon','info')">1Y</div>
          <div class="pill" onclick="showToast('Extended range coming soon','info')">All</div>
        </div>
      </div>
      <div class="chart-wrap"><canvas id="revenueChart" height="280"></canvas></div>
    </div>
    <div class="card">
      <div class="card-header">
        <div><div class="card-title">Students by Department</div><div class="card-subtitle">Current enrollment</div></div>
      </div>
      <div class="chart-wrap"><canvas id="deptChart" height="200"></canvas></div>
      <div style="padding:0 20px 20px">
        <?php
        $depts=[['Sciences',380,'indigo'],['Arts & Humanities',295,'purple'],['Commerce',260,'cyan'],['Engineering',318,'amber']];
        $dtotal=array_sum(array_column($depts,1));
        foreach($depts as [$lbl,$val,$col]):$pct=round($val/$dtotal*100);
        ?>
        <div class="stat-row">
          <div class="flex gap-8 items-center">
            <div style="width:8px;height:8px;border-radius:50%;background:var(--<?= $col ?>)"></div>
            <span class="stat-label"><?= $lbl ?></span>
          </div>
          <span class="stat-val"><?= $val ?> <span class="text-3"><?= $pct ?>%</span></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="section-grid g2">
    <div class="card">
      <div class="card-header">
        <div class="card-title"><?= icon('activity', 15) ?> Recent Fee Payments</div>
        <a href="<?= mod_url('fees.php') ?>" class="btn btn-ghost btn-sm"><?= icon('external-link', 13) ?> View all</a>
      </div>
      <div class="table-outer">
        <table class="dt">
          <thead><tr><th>Receipt #</th><th>Student</th><th>Amount</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach($txns as $t): $pos = $t['amount'] >= 0; ?>
          <tr>
            <td class="td-mono"><?= htmlspecialchars($t['invoice_no']) ?></td>
            <td>
              <div class="td-main"><?= htmlspecialchars($t['client_name']) ?></div>
              <div class="text-xs text-3"><?= time_ago($t['created_at']) ?></div>
            </td>
            <td style="font-weight:700;color:<?= $pos ? 'var(--green)' : 'var(--red)' ?>">
              <?= $pos ? '+' : '' ?><?= money($t['amount']) ?>
            </td>
            <td><?php $s=$t['status'];$sc=match($s){'Paid'=>'b-green','Pending'=>'b-amber','Overdue'=>'b-red',default=>'b-muted'};echo "<span class='badge $sc'>$s</span>"; ?></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="flex" style="flex-direction:column;gap:14px">
      <div class="card">
        <div class="card-header">
          <div class="card-title"><?= icon('briefcase', 15) ?> Course Progress</div>
          <a href="<?= mod_url('academics.php') ?>" class="btn btn-ghost btn-xs"><?= icon('chevron-right', 13) ?></a>
        </div>
        <div class="card-body" style="padding-top:8px">
          <?php
          $courses=[['Computer Science 101',82,'On Track','prog-indigo'],['Mathematics — Grade 11',91,'Ahead','prog-green'],['English Literature',54,'At Risk','prog-red'],['Biology Lab',68,'On Track','prog-cyan']];
          foreach($courses as [$name,$pct,$status,$cls]):
            $sc=match($status){'On Track'=>'b-green','Ahead'=>'b-cyan','At Risk'=>'b-red',default=>'b-muted'};
          ?>
          <div style="margin-bottom:14px">
            <div class="flex justify-between items-center mb-4">
              <span class="text-sm font-medium" style="max-width:60%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($name) ?></span>
              <span class="badge <?= $sc ?>"><?= $status ?></span>
            </div>
            <div class="progress"><div class="progress-bar <?= $cls ?>" data-w="<?= $pct ?>%"></div></div>
            <div class="text-xs text-3 mt-4"><?= $pct ?>% of syllabus covered</div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="card">
        <div class="card-header">
          <div class="card-title"><?= icon('shield', 15) ?> Campus Services</div>
          <span class="badge b-green">All Operational</span>
        </div>
        <div class="card-body" style="padding-top:8px">
          <?php foreach([['Student Portal','Online','green'],['Fee Gateway','Online','green'],['Library System','95%','green'],['Attendance App','Online','green']] as [$lbl,$val,$col]): ?>
          <div class="stat-row">
            <div class="flex gap-8 items-center">
              <div style="width:6px;height:6px;border-radius:50%;background:var(--<?= $col ?>)"></div>
              <span class="stat-label"><?= $lbl ?></span>
            </div>
            <span class="stat-val text-<?= $col === 'green' ? 'green' : 'amber' ?>"><?= $val ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

</main>
</div>
<?php include 'includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded',()=>{
  const labels=<?= json_encode(array_column($chart,'l')) ?>;
  const rev=<?= json_encode(array_column($chart,'rev')) ?>;
  const exp=<?= json_encode(array_column($chart,'exp')) ?>;
  Chart.defaults.color='#71717a';Chart.defaults.font.family='Inter,sans-serif';Chart.defaults.font.size=12;
  const g='rgba(255,255,255,0.04)';
  new Chart(document.getElementById('revenueChart'),{
    type:'bar',data:{labels,datasets:[
      {label:'Fee Collected',data:rev,backgroundColor:'rgba(99,102,241,0.85)',borderRadius:5,borderSkipped:false},
      {label:'Expenses',data:exp,backgroundColor:'rgba(168,85,247,0.35)',borderRadius:5,borderSkipped:false}
    ]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',align:'end',labels:{boxWidth:10,boxHeight:10,borderRadius:3}}},
      scales:{x:{grid:{color:g},border:{dash:[4]}},y:{grid:{color:g},border:{dash:[4]},ticks:{callback:v=>'$'+v.toLocaleString()}}}}
  });
  new Chart(document.getElementById('deptChart'),{
    type:'doughnut',
    data:{labels:['Sciences','Arts & Hum.','Commerce','Engineering'],
      datasets:[{data:[380,295,260,318],backgroundColor:['rgba(99,102,241,0.85)','rgba(168,85,247,0.7)','rgba(6,182,212,0.7)','rgba(245,158,11,0.7)'],borderWidth:0,hoverOffset:6}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},cutout:'72%'}
  });
});
</script>
