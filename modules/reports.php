<?php
define('PAGE_TITLE', 'Reports');
require_once '../config/session.php';
require_once '../config/app.php';
require_once '../config/data.php';
require_once '../includes/icons.php';
requireLogin();

$dp = new DataProvider();

include '../includes/header.php';
include '../includes/sidebar.php';
?>
<div class="main">
<?php include '../includes/topbar.php'; ?>
<main class="page">

  <div class="page-header">
    <div><h1><?= icon('bar-chart',22) ?> Reports & Analytics</h1><p>Academic intelligence, fee analytics, and institutional insights</p></div>
    <div class="page-actions">
      <button class="btn btn-secondary btn-sm" onclick="showToast('Exporting report...','info')"><?= icon('download',14) ?> Export PDF</button>
      <button class="btn btn-primary" onclick="showToast('Scheduling coming soon','info')"><?= icon('calendar',14) ?> Schedule</button>
    </div>
  </div>

  <!-- Report Tabs -->
  <div class="tab-bar mb-20" id="reportTabs">
    <div class="tab active" data-tab="overview" onclick="switchTab(this,'overview')">Overview</div>
    <div class="tab" data-tab="fees" onclick="switchTab(this,'fees')">Fees</div>
    <div class="tab" data-tab="academics" onclick="switchTab(this,'academics')">Academics</div>
    <div class="tab" data-tab="hr" onclick="switchTab(this,'hr')">Staff</div>
  </div>

  <!-- Overview Tab -->
  <div id="tab-overview">
    <div class="kpi-grid mb-20">
      <?php foreach([
        ['Total Students','1,253','users','indigo','up','+48 this term'],
        ['Fee Collected YTD','$4.82M','dollar','green','up','+16.2%'],
        ['Pass Rate (Overall)','91.4%','check-circle','cyan','up','+2.1pp'],
        ['Faculty Count','86','briefcase','purple','up','+3'],
      ] as [$lbl,$val,$ico,$col,$dir,$chg]): ?>
      <div class="card kpi">
        <div class="kpi-top">
          <span class="kpi-label"><?= $lbl ?></span>
          <div class="kpi-icon <?= $col ?>"><?= icon($ico,17) ?></div>
        </div>
        <div class="kpi-value" style="font-size:24px"><?= $val ?></div>
        <div class="kpi-footer">
          <span class="kpi-change <?= $dir ?>"><?= icon("trend-$dir",12) ?> <?= $chg ?></span>
          <span class="kpi-since">vs last year</span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="charts-row mb-20">
      <div class="card">
        <div class="card-header"><div class="card-title">Enrollment Trend</div><div class="card-subtitle">12 months</div></div>
        <div class="chart-wrap"><canvas id="enrollTrendChart" height="280"></canvas></div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">Students by Department</div></div>
        <div class="chart-wrap"><canvas id="deptSourceChart" height="220"></canvas></div>
        <div style="padding:0 20px 20px">
          <?php foreach([['Sciences',380,'indigo'],['Arts & Humanities',295,'purple'],['Commerce',260,'cyan'],['Engineering',318,'amber']] as [$lbl,$cnt,$col]): ?>
          <div class="stat-row">
            <div class="flex gap-8 items-center">
              <div style="width:8px;height:8px;border-radius:50%;background:var(--<?= $col ?>)"></div>
              <span class="stat-label"><?= $lbl ?></span>
            </div>
            <span class="stat-val"><?= $cnt ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="section-grid g3">
      <?php
      $reportCards=[
        ['Fee Summary','Annual fee collection, outstanding balances, and expense breakdown','dollar','indigo'],
        ['Academic Performance','Class averages, pass/fail rates, and top performers','briefcase','green'],
        ['Admission Report','Application funnel, conversion rates, and enrollment stats','target','purple'],
        ['Library Report','Book issues, returns, overdue items, and asset utilization','package','amber'],
        ['Staff Analytics','Attendance, leave, payroll summary, and department headcount','users','cyan'],
        ['Executive Summary','KPI scorecard for institution leadership','bar-chart','red'],
      ];
      foreach($reportCards as [$title,$desc,$ico,$col]):
      ?>
      <div class="card" style="padding:20px;cursor:pointer" onclick="showToast('Generating report...','info')">
        <div class="flex items-center gap-12 mb-12">
          <div class="kpi-icon <?= $col ?>" style="width:40px;height:40px"><?= icon($ico,18) ?></div>
          <div style="min-width:0">
            <div class="font-semibold text-sm"><?= $title ?></div>
            <div class="text-xs text-3">Generated on demand</div>
          </div>
        </div>
        <p class="text-xs text-2" style="line-height:1.6"><?= $desc ?></p>
        <div class="flex gap-8 mt-12">
          <button class="btn btn-primary btn-xs" onclick="event.stopPropagation();showToast('Generating PDF...','info')"><?= icon('download',12) ?> PDF</button>
          <button class="btn btn-secondary btn-xs" onclick="event.stopPropagation();showToast('Exporting CSV...','info')"><?= icon('download',12) ?> CSV</button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Fees Tab -->
  <div id="tab-fees" style="display:none">
    <div class="charts-row">
      <div class="card">
        <div class="card-header"><div class="card-title">Monthly Fee Collection</div></div>
        <div class="chart-wrap"><canvas id="monthFeeChart" height="300"></canvas></div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">Top Fee Categories</div></div>
        <div class="card-body">
          <?php foreach([['Annual Tuition',684500,82],['Exam Fees',128000,15],['Lab & Materials',64000,8],['Sports & Activities',38000,5],['Library Fees',18000,2]] as [$name,$val,$pct]): ?>
          <div style="margin-bottom:14px">
            <div class="flex justify-between items-center mb-4">
              <span class="text-sm font-medium"><?= $name ?></span>
              <span class="text-sm font-bold text-green"><?= compact_money($val) ?></span>
            </div>
            <div class="progress"><div class="progress-bar prog-indigo" data-w="<?= $pct ?>%"></div></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Academics Tab -->
  <div id="tab-academics" style="display:none">
    <div class="charts-row">
      <div class="card">
        <div class="card-header"><div class="card-title">Average Score by Department</div></div>
        <div class="chart-wrap"><canvas id="scoreChart" height="300"></canvas></div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">Pass Rate Trend</div></div>
        <div class="chart-wrap"><canvas id="passRateChart" height="280"></canvas></div>
      </div>
    </div>
  </div>

  <!-- Staff Tab -->
  <div id="tab-hr" style="display:none">
    <div class="charts-row">
      <div class="card">
        <div class="card-header"><div class="card-title">Staff Headcount Over Time</div></div>
        <div class="chart-wrap"><canvas id="headcountChart" height="300"></canvas></div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">Leave by Type</div></div>
        <div class="chart-wrap"><canvas id="leaveChart" height="280"></canvas></div>
      </div>
    </div>
  </div>

</main>
</div>
<?php include '../includes/footer.php'; ?>
<script>
function switchTab(el,id){
  document.querySelectorAll('#reportTabs .tab').forEach(t=>t.classList.remove('active'));
  el.classList.add('active');
  ['overview','fees','academics','hr'].forEach(t=>{
    const p=document.getElementById('tab-'+t);
    if(p) p.style.display=t===id?'':'none';
  });
  initCharts(id);
}

const chartsInited={};
function initCharts(tab){
  if(chartsInited[tab]) return;
  chartsInited[tab]=true;
  const g='rgba(255,255,255,0.04)';
  Chart.defaults.color='#71717a';Chart.defaults.font.family='Inter,sans-serif';Chart.defaults.font.size=12;
  const months=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

  if(tab==='overview'){
    new Chart(document.getElementById('enrollTrendChart'),{
      type:'line',
      data:{labels:months,datasets:[{label:'Students',data:[1180,1192,1198,1205,1212,1220,1225,1231,1238,1243,1248,1253],borderColor:'rgba(99,102,241,1)',backgroundColor:'rgba(99,102,241,0.12)',fill:true,tension:0.4,pointRadius:4}]},
      options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{grid:{color:g},border:{dash:[4]}},y:{grid:{color:g},border:{dash:[4]},min:1150}}}
    });
    new Chart(document.getElementById('deptSourceChart'),{
      type:'doughnut',
      data:{labels:['Sciences','Arts & Hum.','Commerce','Engineering'],datasets:[{data:[380,295,260,318],backgroundColor:['rgba(99,102,241,0.85)','rgba(168,85,247,0.7)','rgba(6,182,212,0.7)','rgba(245,158,11,0.7)'],borderWidth:0}]},
      options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},cutout:'65%'}
    });
  } else if(tab==='fees'){
    new Chart(document.getElementById('monthFeeChart'),{
      type:'bar',
      data:{labels:months,datasets:[
        {label:'Tuition',data:[380,510,440,562,591,625,660,695,632,745,718,780],backgroundColor:'rgba(99,102,241,0.8)',borderRadius:4,borderSkipped:false},
        {label:'Exam & Lab',data:[40,50,48,55,58,60,62,64,60,68,65,70],backgroundColor:'rgba(168,85,247,0.5)',borderRadius:4,borderSkipped:false},
        {label:'Other',data:[20,25,22,28,30,32,34,36,30,38,36,40],backgroundColor:'rgba(6,182,212,0.5)',borderRadius:4,borderSkipped:false}
      ]},
      options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',align:'end',labels:{boxWidth:10,borderRadius:3}}},
        scales:{x:{grid:{color:g},border:{dash:[4]},stacked:true},y:{grid:{color:g},border:{dash:[4]},stacked:true,ticks:{callback:v=>'$'+v+'K'}}}}
    });
  } else if(tab==='academics'){
    new Chart(document.getElementById('scoreChart'),{
      type:'bar',
      data:{labels:['Sciences','Mathematics','Arts & Hum.','Commerce','Engineering','Sports'],datasets:[{data:[78,82,74,71,80,88],backgroundColor:['rgba(99,102,241,0.8)','rgba(6,182,212,0.7)','rgba(168,85,247,0.7)','rgba(245,158,11,0.7)','rgba(34,197,94,0.7)','rgba(239,68,68,0.6)'],borderRadius:5,borderSkipped:false}]},
      options:{responsive:true,maintainAspectRatio:false,indexAxis:'y',plugins:{legend:{display:false}},scales:{x:{grid:{color:g},border:{dash:[4]},max:100,ticks:{callback:v=>v+'%'}},y:{grid:{display:false}}}}
    });
    new Chart(document.getElementById('passRateChart'),{
      type:'line',
      data:{labels:months,datasets:[{label:'Pass Rate',data:[88,90,89,91,90,92,91,93,92,93,91,92],borderColor:'rgba(34,197,94,1)',backgroundColor:'rgba(34,197,94,0.1)',fill:true,tension:0.3,pointRadius:4}]},
      options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{grid:{color:g},border:{dash:[4]}},y:{grid:{color:g},border:{dash:[4]},min:80,max:100,ticks:{callback:v=>v+'%'}}}}
    });
  } else if(tab==='hr'){
    new Chart(document.getElementById('headcountChart'),{
      type:'line',
      data:{labels:months,datasets:[{label:'Staff',data:[80,80,81,82,82,83,83,84,84,85,85,86],borderColor:'rgba(34,197,94,1)',backgroundColor:'rgba(34,197,94,0.1)',fill:true,tension:0.3,pointRadius:4}]},
      options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{grid:{color:g},border:{dash:[4]}},y:{grid:{color:g},border:{dash:[4]},min:75}}}
    });
    new Chart(document.getElementById('leaveChart'),{
      type:'bar',
      data:{labels:['Q1 25','Q2 25','Q3 25','Q4 25','Q1 26','Q2 26'],datasets:[
        {label:'Medical',data:[4,6,5,4,3,5],backgroundColor:'rgba(239,68,68,0.7)',borderRadius:4,borderSkipped:false},
        {label:'Personal',data:[3,4,3,2,2,3],backgroundColor:'rgba(245,158,11,0.5)',borderRadius:4,borderSkipped:false},
        {label:'Conference',data:[2,3,4,3,4,3],backgroundColor:'rgba(99,102,241,0.5)',borderRadius:4,borderSkipped:false}
      ]},
      options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',align:'end',labels:{boxWidth:10}}},scales:{x:{grid:{color:g},border:{dash:[4]},stacked:true},y:{grid:{color:g},border:{dash:[4]},stacked:true}}}
    });
  }
}
document.addEventListener('DOMContentLoaded',()=>initCharts('overview'));
</script>
