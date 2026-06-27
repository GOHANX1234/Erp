<?php
define('PAGE_TITLE', 'Settings');
require_once '../config/session.php';
require_once '../config/app.php';
require_once '../includes/icons.php';
requireLogin();

$u   = currentUser();
$tab = $_GET['tab'] ?? 'institution';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = 'saved';
}

$tabs = [
    'institution'  => [icon('building',15), 'Institution'],
    'users'        => [icon('users',15), 'Users'],
    'security'     => [icon('shield',15), 'Security'],
    'notifications'=> [icon('bell',15), 'Notifications'],
    'billing'      => [icon('credit-card',15), 'Billing'],
    'api'          => [icon('key',15), 'API & Integrations'],
];

include '../includes/header.php';
include '../includes/sidebar.php';
?>
<div class="main">
<?php include '../includes/topbar.php'; ?>
<main class="page">

  <?php if($msg==='saved'): ?><div class="alert alert-green"><?= icon('check-circle',16) ?><p>Settings saved successfully.</p></div><?php endif; ?>

  <div class="page-header">
    <div><h1><?= icon('settings',22) ?> Settings</h1><p>Configure your EduCore institution workspace</p></div>
  </div>

  <div class="settings-layout">
    <!-- Tab Nav -->
    <div class="settings-nav-scroll">
      <div class="card settings-sidenav" id="settingsNav">
        <?php foreach($tabs as $key=>[$ico,$label]): ?>
        <a href="?tab=<?= $key ?>" class="nav-link <?= $tab===$key?'active':'' ?>" <?= $tab===$key?'id="activeSettingsTab"':'' ?>>
          <?= $ico ?> <span><?= $label ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Settings Panel -->
    <div>

      <?php if($tab==='institution'): ?>
      <div class="card">
        <div class="card-header"><div class="card-title">Institution Information</div></div>
        <div class="card-body">
          <form method="POST">
            <div class="form-row mb-12">
              <div class="form-group"><label class="form-label">Institution Name</label><input type="text" class="form-control" value="EduCore Academy"></div>
              <div class="form-group"><label class="form-label">Institution Type</label>
                <select class="form-control"><option>Secondary School</option><option>Primary School</option><option>College</option><option>University</option><option>International School</option></select>
              </div>
            </div>
            <div class="form-row mb-12">
              <div class="form-group"><label class="form-label">Official Email</label><input type="email" class="form-control" value="admin@educore.app"></div>
              <div class="form-group"><label class="form-label">Phone</label><input type="tel" class="form-control" value="+1 (555) 000-1234"></div>
            </div>
            <div class="form-row mb-12">
              <div class="form-group"><label class="form-label">Website</label><input type="url" class="form-control" value="https://educore.app"></div>
              <div class="form-group"><label class="form-label">Academic Year Start</label>
                <select class="form-control"><option>January</option><option selected>August</option><option>September</option><option>April</option></select>
              </div>
            </div>
            <div class="form-group mb-16"><label class="form-label">Address</label><textarea class="form-control" rows="2">123 Education Lane, Knowledge City, CA 94102</textarea></div>
            <div class="form-row mb-16">
              <div class="form-group"><label class="form-label">Currency</label>
                <select class="form-control"><option>USD — US Dollar</option><option>EUR — Euro</option><option>GBP — British Pound</option><option>INR — Indian Rupee</option></select>
              </div>
              <div class="form-group"><label class="form-label">Timezone</label>
                <select class="form-control"><option>America/New_York</option><option>America/Los_Angeles</option><option>Europe/London</option><option>Asia/Kolkata</option><option>Asia/Tokyo</option></select>
              </div>
            </div>
            <button type="submit" class="btn btn-primary"><?= icon('check',14) ?> Save Changes</button>
          </form>
        </div>
      </div>

      <?php elseif($tab==='users'): ?>
      <div class="card">
        <div class="card-header">
          <div class="card-title">Users & Roles</div>
          <button class="btn btn-primary btn-sm" onclick="showToast('Invite sent','success')"><?= icon('plus',13) ?> Invite User</button>
        </div>
        <div class="table-outer">
          <table class="dt">
            <thead><tr><th>User</th><th>Role</th><th class="mob-hide">Last Active</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach([
              ['Admin User','admin@educore.app','Administrator','2 minutes ago','Active'],
              ['Dr. Sarah Mitchell','sarah@educore.app','Head of Sciences','1 hour ago','Active'],
              ['Mr. James Wilson','james@educore.app','Teacher','3 hours ago','Active'],
              ['Ms. Emily Chen','emily@educore.app','Teacher','1 day ago','Inactive'],
              ['Mr. Lucas Andrade','lucas@educore.app','Finance Officer','4 hours ago','Active'],
            ] as [$name,$email,$role,$last,$status]):
              $initials=implode('',array_map(fn($w)=>strtoupper($w[0]),array_slice(explode(' ',$name),0,2)));
              $sc=$status==='Active'?'b-green':'b-muted';
            ?>
            <tr>
              <td>
                <div class="flex items-center gap-10">
                  <div class="avatar av-sm"><?= $initials ?></div>
                  <div>
                    <div class="td-main"><?= htmlspecialchars($name) ?></div>
                    <div class="text-xs text-3"><?= htmlspecialchars($email) ?></div>
                  </div>
                </div>
              </td>
              <td><span class="badge b-indigo"><?= htmlspecialchars($role) ?></span></td>
              <td class="text-xs text-2 mob-hide"><?= $last ?></td>
              <td><span class="badge <?= $sc ?>"><?= $status ?></span></td>
              <td>
                <div class="flex gap-4">
                  <button class="btn btn-xs btn-ghost" onclick="showToast('Edit user coming soon','info')"><?= icon('edit',13) ?></button>
                  <button class="btn btn-xs btn-ghost" onclick="showToast('Removed user','error')"><?= icon('trash',13) ?></button>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php elseif($tab==='security'): ?>
      <div class="card mb-16">
        <div class="card-header"><div class="card-title">Password & Authentication</div></div>
        <div class="card-body">
          <form method="POST">
            <div class="form-group mb-12"><label class="form-label">Current Password</label><input type="password" class="form-control" placeholder="••••••••"></div>
            <div class="form-row mb-12">
              <div class="form-group"><label class="form-label">New Password</label><input type="password" class="form-control" placeholder="Min 8 characters"></div>
              <div class="form-group"><label class="form-label">Confirm Password</label><input type="password" class="form-control" placeholder="Repeat password"></div>
            </div>
            <button type="submit" class="btn btn-primary"><?= icon('lock',14) ?> Update Password</button>
          </form>
        </div>
      </div>
      <div class="card mb-16">
        <div class="card-header"><div class="card-title">Two-Factor Authentication</div><span class="badge b-red">Disabled</span></div>
        <div class="card-body">
          <p class="text-2 text-sm mb-16">Add an extra layer of security with TOTP authenticator app.</p>
          <button class="btn btn-primary" onclick="showToast('2FA setup coming soon','info')"><?= icon('shield',14) ?> Enable 2FA</button>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">Active Sessions</div></div>
        <div class="card-body">
          <?php foreach([['Chrome on macOS','San Francisco, CA — Current session','green'],['Safari on iPhone','New York, NY — 2 days ago','amber']] as [$browser,$info,$col]): ?>
          <div class="flex justify-between items-center" style="padding:10px 0;border-bottom:1px solid var(--border)">
            <div>
              <div class="text-sm font-medium"><?= $browser ?></div>
              <div class="text-xs text-3"><?= $info ?></div>
            </div>
            <?php if($col==='amber'): ?><button class="btn btn-xs btn-danger" onclick="showToast('Session revoked','error')"><?= icon('x',12) ?> Revoke</button><?php else: ?><span class="badge b-green">This device</span><?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <?php elseif($tab==='notifications'): ?>
      <div class="card">
        <div class="card-header"><div class="card-title">Notification Preferences</div></div>
        <div class="card-body">
          <?php foreach([
            ['Email Notifications','Receive email alerts for important institutional events','1'],
            ['Fee Reminders','Notify parents 7 days before fee due dates','1'],
            ['Leave Approvals','Email when staff leave requests need your review','1'],
            ['Low Stock Alerts','Alert when library assets drop below minimum','1'],
            ['Exam Reminders','Automated reminders before scheduled exams','1'],
            ['Weekly Digest','Summary report every Monday morning','0'],
            ['Platform Updates','EduCore product news and feature announcements','0'],
          ] as [$title,$desc,$checked]): ?>
          <div class="toggle-wrap">
            <div class="toggle-info">
              <h4><?= $title ?></h4>
              <p><?= $desc ?></p>
            </div>
            <label class="toggle">
              <input type="checkbox" <?= $checked?'checked':'' ?> onchange="showToast('Preference updated','success')">
              <div class="toggle-track"></div>
              <div class="toggle-thumb"></div>
            </label>
          </div>
          <?php endforeach; ?>
          <div class="mt-16">
            <button class="btn btn-primary" onclick="showToast('Notification settings saved','success')"><?= icon('check',14) ?> Save Preferences</button>
          </div>
        </div>
      </div>

      <?php elseif($tab==='billing'): ?>
      <div class="card mb-16">
        <div class="card-header"><div class="card-title">Current Plan</div><span class="badge b-indigo">Institution Pro</span></div>
        <div class="card-body">
          <div class="flex justify-between items-center flex-wrap gap-12">
            <div>
              <div class="text-base font-bold mb-4">$299 / month</div>
              <div class="text-xs text-2">Up to 2,000 students &bull; All modules &bull; Priority support</div>
              <div class="text-xs text-3 mt-4">Next billing: July 27, 2026</div>
            </div>
            <button class="btn btn-secondary" onclick="showToast('Opening upgrade flow...','info')"><?= icon('zap',14) ?> Upgrade</button>
          </div>
        </div>
      </div>
      <div class="card mb-16">
        <div class="card-header"><div class="card-title">Payment Method</div></div>
        <div class="api-key-row">
          <?= icon('credit-card',16) ?>
          <div class="flex-1">
            <div class="text-sm font-medium">Visa ending in 4242</div>
            <div class="text-xs text-3">Expires 08/2028</div>
          </div>
          <button class="btn btn-secondary btn-sm" onclick="showToast('Card management coming soon','info')"><?= icon('edit',13) ?> Update</button>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">Billing History</div></div>
        <div class="table-outer">
          <table class="dt">
            <thead><tr><th>Date</th><th>Description</th><th>Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach([['Jun 2026','Institution Pro — Monthly','$299.00','Paid'],['May 2026','Institution Pro — Monthly','$299.00','Paid'],['Apr 2026','Institution Pro — Monthly','$299.00','Paid']] as [$date,$desc,$amt,$st]): ?>
            <tr>
              <td class="text-2"><?= $date ?></td>
              <td class="td-main"><?= $desc ?></td>
              <td class="font-semibold text-1"><?= $amt ?></td>
              <td><span class="badge b-green"><?= $st ?></span></td>
              <td><button class="btn btn-xs btn-ghost" onclick="showToast('Downloading invoice...','info')"><?= icon('download',12) ?></button></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php elseif($tab==='api'): ?>
      <div class="card mb-16">
        <div class="card-header">
          <div class="card-title">API Keys</div>
          <button class="btn btn-primary btn-sm" onclick="showToast('New API key generated. Save it now!','success')"><?= icon('plus',13) ?> Generate Key</button>
        </div>
        <div class="card-body">
          <div class="api-key-row">
            <div>
              <div class="text-sm font-semibold mb-4">Production Key</div>
              <div class="api-key-mono">edu_live_sk_••••••••••••••••••••••3a9f</div>
            </div>
            <div class="flex gap-8">
              <button class="btn btn-xs btn-ghost" onclick="copyText('edu_live_sk_EXAMPLE_KEY_3a9f');showToast('Copied','success')"><?= icon('copy',12) ?></button>
              <button class="btn btn-xs btn-danger" onclick="showToast('Key revoked','error')"><?= icon('trash',12) ?></button>
            </div>
          </div>
          <div class="api-key-row">
            <div>
              <div class="text-sm font-semibold mb-4">Test Key</div>
              <div class="api-key-mono">edu_test_sk_••••••••••••••••••••••b7c2</div>
            </div>
            <div class="flex gap-8">
              <button class="btn btn-xs btn-ghost" onclick="copyText('edu_test_sk_EXAMPLE_KEY_b7c2');showToast('Copied','success')"><?= icon('copy',12) ?></button>
              <button class="btn btn-xs btn-danger" onclick="showToast('Key revoked','error')"><?= icon('trash',12) ?></button>
            </div>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><div class="card-title">Integrations</div></div>
        <div class="card-body">
          <?php foreach([
            ['Google Workspace','Gmail and Calendar sync for staff','mail','Installed'],
            ['Zoom','Online classes and parent-teacher meetings','globe','Installed'],
            ['SMS Gateway','Automated SMS for fee reminders & alerts','send','Not Connected'],
            ['WhatsApp Business','Parent communication via WhatsApp','message','Not Connected'],
            ['Stripe','Online fee payment processing','credit-card','Not Connected'],
          ] as [$name,$desc,$ico,$status]):
            $connected=$status==='Installed';
          ?>
          <div class="flex justify-between items-center flex-wrap gap-12" style="padding:12px 0;border-bottom:1px solid var(--border)">
            <div class="flex items-center gap-12">
              <div class="kpi-icon indigo" style="width:36px;height:36px;flex-shrink:0"><?= icon($ico,16) ?></div>
              <div>
                <div class="text-sm font-semibold"><?= $name ?></div>
                <div class="text-xs text-3"><?= $desc ?></div>
              </div>
            </div>
            <?php if($connected): ?>
            <div class="flex gap-8 items-center">
              <span class="badge b-green">Connected</span>
              <button class="btn btn-xs btn-danger" onclick="showToast('Disconnected <?= $name ?>','error')">Disconnect</button>
            </div>
            <?php else: ?>
            <button class="btn btn-xs btn-primary" onclick="showToast('Connecting to <?= $name ?>...','info')"><?= icon('link',12) ?> Connect</button>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>

</main>
</div>
<?php include '../includes/footer.php'; ?>
