<?php
require_once 'auth_check.php';
require_once '../db_config.php';

$page_title  = 'Account Settings';
$active_page = 'settings';

$error   = '';
$success = '';
$admin_id = $_SESSION['admin_id'];

$db = getDB();


$stmt = $db->prepare("SELECT username, full_name, created_at, last_login FROM admin_users WHERE id = ?");
$stmt->bind_param('i', $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $full_name = trim($_POST['full_name'] ?? '');
        if ($full_name === '') {
            $error = 'Full name cannot be empty.';
        } else {
            $upd = $db->prepare("UPDATE admin_users SET full_name = ? WHERE id = ?");
            $upd->bind_param('si', $full_name, $admin_id);
            if ($upd->execute()) {
                $_SESSION['admin_name'] = $full_name;
                $admin['full_name']     = $full_name;
                $success = 'Profile updated successfully.';
            } else {
                $error = 'Failed to update profile.';
            }
        }
    }

    if ($action === 'change_password') {
        $current  = trim($_POST['current_password']  ?? '');
        $new_pass = trim($_POST['new_password']       ?? '');
        $confirm  = trim($_POST['confirm_password']   ?? '');

        if ($current === '' || $new_pass === '' || $confirm === '') {
            $error = 'All password fields are required.';
        } elseif (strlen($new_pass) < 6) {
            $error = 'New password must be at least 6 characters.';
        } elseif ($new_pass !== $confirm) {
            $error = 'New passwords do not match.';
        } else {
            $chk = $db->prepare("SELECT password FROM admin_users WHERE id = ?");
            $chk->bind_param('i', $admin_id);
            $chk->execute();
            $stored = $chk->get_result()->fetch_assoc()['password'];

            $ok = strlen($stored) >= 60 && str_starts_with($stored, '$2')
                    ? password_verify($current, $stored)
                    : ($current === $stored);

            if (!$ok) {
                $error = 'Current password is incorrect.';
            } else {
                $hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $upd  = $db->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                $upd->bind_param('si', $hash, $admin_id);
                if ($upd->execute()) {
                    $success = 'Password changed successfully.';
                } else {
                    $error = 'Failed to update password.';
                }
            }
        }
    }
}

$db->close();

include '_layout.php';
?>

<style>
  .settings-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    max-width: 900px;
  }
  @media (max-width: 700px) { .settings-grid { grid-template-columns: 1fr; } }

  .settings-card { }
  .settings-card-header {
    padding-bottom: 1.1rem;
    margin-bottom: 1.4rem;
    border-bottom: 1px solid rgba(144,19,53,0.08);
  }
  .settings-card-header .card-mono {
    font-family: Arial, sans-serif;
    font-size: 0.58rem;
    letter-spacing: 0.18em;
    color: var(--gold);
    text-transform: uppercase;
    display: block;
    margin-bottom: 0.3rem;
  }
  .settings-card-header h2 {
    font-family: Arial, sans-serif;
    font-weight: 800;
    font-size: 1.1rem;
    color: var(--white);
  }
  .settings-card-header p {
    font-size: 0.78rem;
    color: var(--muted);
    margin-top: 0.2rem;
  }

  .profile-avatar {
    width: 72px; height: 72px;
    background: linear-gradient(135deg, var(--cyan), var(--cyan2));
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: Arial, sans-serif;
    font-weight: 900;
    font-size: 1.8rem;
    color: #ffffff;
    text-transform: uppercase;
    margin: 0 auto 1.2rem;
    box-shadow: 0 0 0 3px rgba(144,19,53,0.2), 0 0 20px rgba(144,19,53,0.15);
  }

  .meta-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.6rem 0;
    border-bottom: 1px solid rgba(144,19,53,0.05);
    font-size: 0.82rem;
  }
  .meta-row:last-child { border-bottom: none; }
  .meta-label {
    font-family: Arial, sans-serif;
    font-size: 0.6rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--muted);
    min-width: 90px;
  }
  .meta-value { color: var(--white2); }
  .meta-value.cyan { color: var(--cyan); }

  .pass-toggle-wrap { position: relative; }
  .pass-eye {
    position: absolute; right: 0.9rem; top: 50%; transform: translateY(-50%);
    cursor: pointer; color: var(--muted); font-size: 0.9rem; transition: color 0.2s;
    user-select: none;
  }
  .pass-eye:hover { color: var(--cyan); }
</style>

<?php if ($error): ?>
  <div class="alert alert-error fade-up">⚠ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
  <div class="alert alert-success fade-up">✓ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="settings-grid">

  
  <div class="card settings-card fade-up">
    <div class="settings-card-header">

      <h2>👤 Edit Profile</h2>
      <p>Update your display name.</p>
    </div>

    <div class="profile-avatar"><?= mb_substr($admin['full_name'] ?? 'A', 0, 1) ?></div>

    <div style="margin-bottom:1.4rem">
      <div class="meta-row">
        <span class="meta-label">Username</span>
        <span class="meta-value cyan"><?= htmlspecialchars($admin['username']) ?></span>
      </div>
      <div class="meta-row">
        <span class="meta-label">Created</span>
        <span class="meta-value"><?= $admin['created_at'] !== '0000-00-00 00:00:00' ? date('M d, Y', strtotime($admin['created_at'])) : '—' ?></span>
      </div>
      <div class="meta-row">
        <span class="meta-label">Last Login</span>
        <span class="meta-value"><?= $admin['last_login'] ? date('M d, Y g:i A', strtotime($admin['last_login'])) : '—' ?></span>
      </div>
    </div>

    <form method="POST">
      <input type="hidden" name="action" value="update_profile" />
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($admin['full_name']) ?>" required />
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;background:#fdba25;border-color:#fdba25;color:#262626;">Save Changes</button>
    </form>
  </div>


  <div class="card settings-card fade-up fade-up-d2">
    <div class="settings-card-header">
     
      <h2>🔑 Change Password</h2>
      <p>Keep your account secure with a strong password.</p>
    </div>

    <form method="POST">
      <input type="hidden" name="action" value="change_password" />

      <div class="form-group">
        <label>Current Password</label>
        <div class="pass-toggle-wrap">
          <input type="password" name="current_password" id="cp1" class="form-control" placeholder="Enter current password" style="padding-right:2.6rem" required />
          <span class="pass-eye" onclick="togglePass('cp1',this)">👁</span>
        </div>
      </div>

      <div class="form-group">
        <label>New Password</label>
        <div class="pass-toggle-wrap">
          <input type="password" name="new_password" id="cp2" class="form-control" placeholder="Min. 6 characters" style="padding-right:2.6rem" required />
          <span class="pass-eye" onclick="togglePass('cp2',this)">👁</span>
        </div>
      </div>

      <div class="form-group">
        <label>Confirm New Password</label>
        <div class="pass-toggle-wrap">
          <input type="password" name="confirm_password" id="cp3" class="form-control" placeholder="Re-enter new password" style="padding-right:2.6rem" required />
          <span class="pass-eye" onclick="togglePass('cp3',this)">👁</span>
        </div>
        <div id="passMatch" style="font-family:Arial,sans-serif;font-size:0.6rem;margin-top:0.3rem;letter-spacing:0.08em">&nbsp;</div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;background:#fdba25;border-color:#fdba25;color:#262626;">Update Password</button>
    </form>
  </div>

</div>

<script>
function togglePass(id, el) {
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  el.textContent = inp.type === 'password' ? '👁' : '🙈';
}

const np = document.getElementById('cp2');
const cp = document.getElementById('cp3');
const ml = document.getElementById('passMatch');
function checkMatch() {
  if (!cp.value) { ml.textContent = '\u00a0'; ml.style.color=''; return; }
  if (np.value === cp.value) { ml.textContent = '✓ Passwords match'; ml.style.color='var(--green)'; }
  else { ml.textContent = '✗ Passwords do not match'; ml.style.color='var(--red)'; }
}
np.addEventListener('input', checkMatch);
cp.addEventListener('input', checkMatch);
</script>

<?php include '_layout_end.php'; ?>
