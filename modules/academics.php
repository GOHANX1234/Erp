<?php
define('PAGE_TITLE', 'Academics & Courses');
require_once '../config/session.php';
require_once '../config/app.php';
require_once '../config/data.php';
require_once '../includes/icons.php';
requireLogin();

$dp       = new DataProvider();
$projects = $dp->getProjects();
$tasks    = $dp->getTasks();

$statusColors   = ['On Track'=>'b-green','Ahead'=>'b-cyan','At Risk'=>'b-red','Planning'=>'b-muted','Completed'=>'b-indigo'];
$priorityColors = ['Critical'=>'b-red','High'=>'b-amber','Medium'=>'b-indigo','Low'=>'b-muted'];
$taskStatusColors=['Done'=>'b-green','In Progress'=>'b-indigo','In Review'=>'b-cyan','Todo'=>'b-muted'];
$progColors     = ['On Track'=>'prog-green','Ahead'=>'prog-cyan','At Risk'=>'prog-red','Planning'=>'prog-indigo','Completed'=>'prog-indigo'];

$atRisk   = count(array_filter($projects, fn($p)=>$p['status']==='At Risk'));
$doneTasks= count(array_filter($tasks, fn($t)=>$t['status']==='Done'));
$onTrack  = count(array_filter($projects, fn($p)=>$p['status']==='On Track'||$p['status']==='Ahead'));

include '../includes/header.php';
include '../includes/sidebar.php';
?>
<div class="main">
<?php include '../includes/topbar.php'; ?>
<main class="page">

  <div class="page-header">
    <div><h1><?= icon('briefcase',22) ?> Academics & Courses</h1><p>Course progress, assignments, and academic performance</p></div>
    <div class="page-actions">
      <button class="btn btn-secondary btn-sm" onclick="showToast('Exporting academic report...','info')"><?= icon('download',14) ?> Export</button>
      <button class="btn btn-primary" onclick="openModal('addProjModal')"><?= icon('plus',14) ?> New Course</button>
    </div>
  </div>

  <div class="kpi-grid mb-20">
    <?php foreach([
      ['Total Courses',count($projects),'briefcase','indigo'],
      ['At Risk',$atRisk,'alert','red'],
      ['On Track / Ahead',$onTrack,'check-circle','green'],
      ['Tasks Done',$doneTasks.'/'.count($tasks),'check-circle','amber'],
    ] as [$lbl,$val,$ico,$col]): ?>
    <div class="card kpi">
      <div class="kpi-top">
        <span class="kpi-label"><?= $lbl ?></span>
        <div class="kpi-icon <?= $col ?>"><?= icon($ico,17) ?></div>
      </div>
      <div class="kpi-value" style="font-size:24px"><?= $val ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Course Cards -->
  <div class="section-grid g3 mb-20">
    <?php foreach($projects as $proj):
      $sc=$statusColors[$proj['status']]??'b-muted';
      $pc=$priorityColors[$proj['priority']]??'b-muted';
      $bc=$progColors[$proj['status']]??'prog-indigo';
      $daysLeft=max(0,ceil((strtotime($proj['deadline'])-time())/86400));
    ?>
    <div class="card proj-card" onclick="showToast('Course detail view coming soon','info')">
      <div class="proj-status-row">
        <span class="badge <?= $sc ?>"><?= htmlspecialchars($proj['status']) ?></span>
        <span class="badge <?= $pc ?>"><?= htmlspecialchars($proj['priority']) ?></span>
      </div>
      <div>
        <div class="proj-name"><?= htmlspecialchars($proj['name']) ?></div>
        <div class="proj-meta"><?= icon('users',12) ?> <?= htmlspecialchars($proj['team']) ?></div>
      </div>
      <div>
        <div class="flex justify-between items-center mb-4">
          <span class="text-xs text-2">Syllabus Progress</span>
          <span class="text-xs font-bold text-1"><?= $proj['progress'] ?>%</span>
        </div>
        <div class="progress"><div class="progress-bar <?= $bc ?>" data-w="<?= $proj['progress'] ?>%"></div></div>
      </div>
      <div class="proj-footer">
        <div class="flex items-center gap-6 text-xs text-3">
          <?= icon('calendar',12) ?>
          <?= $daysLeft>0?"$daysLeft days to exam":'Exam period' ?>
        </div>
        <?php if(!empty($proj['lead_name'])): ?>
        <div class="flex items-center gap-6 text-xs text-3">
          <div class="avatar" style="width:18px;height:18px;font-size:8px;border-radius:4px"><?= strtoupper(substr($proj['lead_name'],0,2)) ?></div>
          <span><?= htmlspecialchars($proj['lead_name']) ?></span>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Task List + Performance Chart -->
  <div class="section-grid g2">
    <div class="card">
      <div class="card-header">
        <div class="card-title"><?= icon('list',15) ?> Assignments & Exams</div>
        <button class="btn btn-primary btn-sm" onclick="showToast('Add task coming soon','info')"><?= icon('plus',13) ?> Add</button>
      </div>
      <div class="table-outer">
        <table class="dt">
          <thead><tr><th>Task / Exam</th><th>Assigned To</th><th>Priority</th><th>Status</th><th>Due</th></tr></thead>
          <tbody>
          <?php foreach($tasks as $t):
            $tc=$taskStatusColors[$t['status']]??'b-muted';
            $pr=$priorityColors[$t['priority']]??'b-muted';
            $overdue=$t['status']!=='Done'&&strtotime($t['due_date'])<time();
          ?>
          <tr>
            <td class="td-main"><?= htmlspecialchars($t['title']) ?></td>
            <td>
              <div class="flex items-center gap-8">
                <div class="avatar" style="width:22px;height:22px;font-size:9px;border-radius:6px"><?= strtoupper(substr($t['assignee_name']??'?',0,2)) ?></div>
                <span class="text-xs text-2"><?= htmlspecialchars($t['assignee_name']??'—') ?></span>
              </div>
            </td>
            <td><span class="badge <?= $pr ?>"><?= htmlspecialchars($t['priority']) ?></span></td>
            <td><span class="badge <?= $tc ?>"><?= htmlspecialchars($t['status']) ?></span></td>
            <td class="<?= $overdue?'text-red font-semibold':'text-2' ?> text-xs">
              <?= date('M j',strtotime($t['due_date'])) ?>
              <?= $overdue?' (overdue)':'' ?>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="card-title"><?= icon('bar-chart',15) ?> Term Performance</div>
        <div class="card-subtitle">Assignments completed per term</div>
      </div>
      <div class="chart-wrap"><canvas id="velocityChart" height="260"></canvas></div>
    </div>
  </div>

</main>
</div>

<div class="modal-overlay" id="addProjModal">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">New Course</h3>
      <button class="modal-close" onclick="closeModal('addProjModal')"><?= icon('x',16) ?></button>
    </div>
    <form data-validate>
      <div class="form-group mb-12"><label class="form-label">Course Name *</label><input type="text" class="form-control" required placeholder="Advanced Physics — Grade 12"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Department</label><input type="text" class="form-control" placeholder="Sciences"></div>
        <div class="form-group"><label class="form-label">Priority</label>
          <select class="form-control"><option>High</option><option>Medium</option><option>Low</option><option>Critical</option></select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Lead Teacher</label><input type="text" class="form-control" placeholder="Dr. Sarah Mitchell"></div>
        <div class="form-group"><label class="form-label">Exam Date</label><input type="date" class="form-control"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('addProjModal')">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="showToast('Connect a database to create courses','info');closeModal('addProjModal')"><?= icon('plus',14) ?> Create Course</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded',()=>{
  const g='rgba(255,255,255,0.04)';
  Chart.defaults.color='#71717a';Chart.defaults.font.family='Inter,sans-serif';Chart.defaults.font.size=12;
  new Chart(document.getElementById('velocityChart'),{
    type:'bar',
    data:{
      labels:['Term 1','Term 2','Term 3','Term 4','Term 5','Term 6'],
      datasets:[
        {label:'Planned',data:[30,34,32,36,34,38],backgroundColor:'rgba(99,102,241,0.3)',borderRadius:4,borderSkipped:false},
        {label:'Completed',data:[28,32,35,33,37,34],backgroundColor:'rgba(99,102,241,0.85)',borderRadius:4,borderSkipped:false}
      ]
    },
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'top',align:'end',labels:{boxWidth:10,borderRadius:3}}},
      scales:{x:{grid:{color:g},border:{dash:[4]}},y:{grid:{color:g},border:{dash:[4]}}}}
  });
});
</script>
