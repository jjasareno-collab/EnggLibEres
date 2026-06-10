<?php
require_once 'auth_check.php';
require_once '../db_config.php';

$page_title  = 'Add Account';
$active_page = 'add_account';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username  = trim($_POST['username']  ?? '');
    $password  = trim($_POST['password']  ?? '');
    $confirm   = trim($_POST['confirm']   ?? '');

    if ($full_name === '' || $username === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id FROM admin_users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Username already exists. Choose a different one.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $db->prepare("INSERT INTO admin_users (username, password, full_name) VALUES (?,?,?)");
            $ins->bind_param('sss', $username, $hash, $full_name);
            if ($ins->execute()) {
                $success = "Account for \"$full_name\" ($username) created successfully.";
            } else {
                $error = 'Database error. Please try again.';
            }
        }
        $db->close();
    }
}

include '_layout.php';
?>

<style>
  .form-card {
    max-width: 560px;
  }
  .form-card .card-header {
    margin-bottom: 1.8rem;
    padding-bottom: 1.2rem;
    border-bottom: 1px solid rgba(144,19,53,0.08);
  }
  .card-header-mono {
    font-family: Arial, sans-serif;
    font-size: 0.6rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--gold);
    display: block;
    margin-bottom: 0.3rem;
  }
  .card-header h2 {
    font-family: Arial, sans-serif;
    font-weight: 800;
    font-size: 1.2rem;
    color: var(--white);
  }
  .card-header p {
    font-size: 0.8rem;
    color: var(--muted);
    margin-top: 0.25rem;
  }
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }
  @media (max-width: 500px) { .form-row { grid-template-columns: 1fr; } }
  .form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
    align-items: center;
  }
  .strength-bar {
    height: 4px;
    border-radius: 4px;
    background: rgba(255,255,255,0.08);
    margin-top: 0.5rem;
    overflow: hidden;
  }
  .strength-fill {
    height: 100%;
    border-radius: 4px;
    transition: width 0.3s, background 0.3s;
    width: 0%;
  }
  .strength-label {
    font-family: Arial, sans-serif;
    font-size: 0.58rem;
    margin-top: 0.3rem;
    letter-spacing: 0.1em;
    color: var(--muted);
  }
  .accounts-list { margin-top: 2rem; }
</style>

<div class="card form-card fade-up">
  <div class="card-header">
   
    <h2>➕ Add New Admin Account</h2>
    <p>Create credentials for another admin to log in to this panel.</p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label>Full Name</label>
      <input type="text" name="full_name" class="form-control" placeholder="e.g. Maria Santos" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required />
    </div>

    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" class="form-control" placeholder="e.g. msantos" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autocomplete="new-password" required />
    </div>

    <div class="form-row">
      <div class="form-group" style="margin-bottom:0">
        <label>Password</label>
        <input type="password" name="password" id="newPass" class="form-control" placeholder="Min. 6 characters" autocomplete="new-password" required />
        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
        <div class="strength-label" id="strengthLabel">Password strength</div>
      </div>
      <div class="form-group" style="margin-bottom:0">
        <label>Confirm Password</label>
        <input type="password" name="confirm" id="confirmPass" class="form-control" placeholder="Re-enter password" autocomplete="new-password" required />
        <div class="strength-label" id="matchLabel">&nbsp;</div>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Create Account →</button>
      <a href="dashboard.php" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>


<div class="card accounts-list fade-up fade-up-d2">
  <div style="font-family:Arial,sans-serif;font-weight:800;font-size:1rem;color:var(--white);margin-bottom:1rem;display:flex;align-items:center;gap:0.6rem">
    🔐 Existing Admin Accounts
    <span style="flex:1;height:1px;background:linear-gradient(90deg,rgba(144,19,53,0.2),transparent);display:block"></span>
  </div>
  <?php
  $db2  = getDB();
  $admins = $db2->query("SELECT id, username, full_name, created_at, last_login FROM admin_users ORDER BY created_at DESC");
  $db2->close();
  ?>
  <div style="overflow-x:auto">
    <table class="data-table">
      <thead>
        <tr><th>#</th><th>Full Name</th><th>Username</th><th>Created</th><th>Last Login</th></tr>
      </thead>
      <tbody>
        <?php $n=1; while ($a = $admins->fetch_assoc()): ?>
        <tr>
          <td style="font-family:Arial,sans-serif;font-size:0.68rem;color:var(--muted)"><?= $n++ ?></td>
          <td style="font-weight:600;color:var(--white)"><?= htmlspecialchars($a['full_name']) ?></td>
          <td><span class="badge badge-gold"><?= htmlspecialchars($a['username']) ?></span></td>
          <td style="font-family:Arial,sans-serif;font-size:0.68rem;color:var(--muted)"><?= $a['created_at'] !== '0000-00-00 00:00:00' ? date('M d, Y', strtotime($a['created_at'])) : '—' ?></td>
          <td style="font-family:Arial,sans-serif;font-size:0.68rem;color:var(--cyan)"><?= $a['last_login'] ? date('M d, Y g:i A', strtotime($a['last_login'])) : '<span style="color:var(--muted)">Never</span>' ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const pass    = document.getElementById('newPass');
const confirm = document.getElementById('confirmPass');
const fill    = document.getElementById('strengthFill');
const lbl     = document.getElementById('strengthLabel');
const matchLbl= document.getElementById('matchLabel');

pass.addEventListener('input', () => {
  const v = pass.value;
  let score = 0;
  if (v.length >= 6)  score++;
  if (v.length >= 10) score++;
  if (/[A-Z]/.test(v)) score++;
  if (/[0-9]/.test(v)) score++;
  if (/[^a-zA-Z0-9]/.test(v)) score++;

  const colors = ['#dc3545','#fd7e14','#fdba25','#00573f','#901335'];
  const labels = ['Too short','Weak','Fair','Good','Strong'];
  const pct    = [20,35,55,75,100];
  const i = Math.min(score, 4);
  fill.style.width      = pct[i] + '%';
  fill.style.background = colors[i];
  lbl.style.color       = colors[i];
  lbl.textContent       = v ? labels[i] : 'Password strength';
  checkMatch();
});

confirm.addEventListener('input', checkMatch);
function checkMatch() {
  if (!confirm.value) { matchLbl.textContent = '\u00a0'; matchLbl.style.color=''; return; }
  if (pass.value === confirm.value) {
    matchLbl.textContent = '✓ Passwords match';
    matchLbl.style.color = 'var(--green)';
  } else {
    matchLbl.textContent = '✗ Passwords do not match';
    matchLbl.style.color = 'var(--red)';
  }
}
</script>

<?php include '_layout_end.php'; ?>
