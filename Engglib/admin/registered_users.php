<?php
require_once 'auth_check.php';
require_once '../db_config.php';

$page_title  = 'Registered Users';
$active_page = 'users';

$db = getDB();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    $action  = $_POST['action'];

    if ($action === 'approve' || $action === 'disapprove') {
        $res = $db->query("SELECT * FROM registrations WHERE id = $user_id");
        if ($res && $res->num_rows > 0) {
            $user = $res->fetch_assoc();
            $fn   = $db->real_escape_string($user['fullname']);
            $af   = $db->real_escape_string($user['affiliation']);
            $des  = $db->real_escape_string($user['designation']);
            $em   = $db->real_escape_string($user['email']);
            $cn   = $db->real_escape_string($user['contactno']);
            $ra   = $db->real_escape_string($user['registered_at']);

            if ($action === 'approve') {
                $db->query("INSERT INTO approved_users (fullname, affiliation, designation, email, contactno, registered_at, approved_at)
                            VALUES ('$fn','$af','$des','$em','$cn','$ra', NOW())");
            } else {
                $db->query("INSERT INTO disapproved_users (fullname, affiliation, designation, email, contactno, registered_at, disapproved_at)
                            VALUES ('$fn','$af','$des','$em','$cn','$ra', NOW())");
            }
            $db->query("DELETE FROM registrations WHERE id = $user_id");
        }
    }

    $redir = 'registered_users.php';
    $qs = [];
    if (!empty($_POST['search'])) $qs[] = 'search=' . urlencode($_POST['search']);
    if (!empty($_POST['page']))   $qs[] = 'page='   . (int)$_POST['page'];
    if ($qs) $redir .= '?' . implode('&', $qs);
    header("Location: $redir");
    exit;
}


$search = trim($_GET['search'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 15;
$offset = ($page - 1) * $limit;

if ($search !== '') {
    $s = '%' . $db->real_escape_string($search) . '%';
    $total_q = $db->query("SELECT COUNT(*) AS c FROM registrations WHERE fullname LIKE '$s' OR affiliation LIKE '$s' OR email LIKE '$s' OR designation LIKE '$s'");
    $rows_q  = $db->query("SELECT * FROM registrations WHERE fullname LIKE '$s' OR affiliation LIKE '$s' OR email LIKE '$s' OR designation LIKE '$s' ORDER BY registered_at DESC LIMIT $limit OFFSET $offset");
} else {
    $total_q = $db->query("SELECT COUNT(*) AS c FROM registrations");
    $rows_q  = $db->query("SELECT * FROM registrations ORDER BY registered_at DESC LIMIT $limit OFFSET $offset");
}

$total_count = $total_q->fetch_assoc()['c'];
$total_pages = (int)ceil($total_count / $limit);
$db->close();

include '_layout.php';
?>

<style>
  .toolbar { display:flex; align-items:center; gap:1rem; margin-bottom:1.5rem; flex-wrap:wrap; position:relative; z-index:300; }
  .search-wrap { position:relative; flex:1; min-width:240px; max-width:420px; }
  .search-wrap input {
    width:100%; background:rgba(144,19,53,0.04); border:1px solid rgba(144,19,53,0.15);
    border-radius:50px; padding:0.7rem 1rem 0.7rem 2.6rem; color:var(--white);
    font-family:Arial,sans-serif; font-size:0.88rem; outline:none; transition:all 0.25s;
  }
  .search-wrap input:focus { border-color:rgba(144,19,53,0.4); box-shadow:0 0 0 3px rgba(144,19,53,0.08); }
  .search-wrap input::placeholder { color:rgba(108,117,125,0.5); }
  .search-icon { position:absolute; left:0.9rem; top:50%; transform:translateY(-50%); color:var(--muted); font-size:0.9rem; pointer-events:none; }
  .count-badge { font-family:Arial,sans-serif; font-size:0.68rem; color:var(--muted); letter-spacing:0.1em; white-space:nowrap; }
  .count-badge strong { color:var(--cyan); }

 
  .dl-wrap { position:relative; }
  .btn-download {
    display:inline-flex; align-items:center; gap:0.45rem;
    padding:0.6rem 1.1rem;
    background:rgba(144,19,53,0.08); border:1px solid rgba(144,19,53,0.28);
    border-radius:8px; color:var(--cyan); cursor:pointer;
    font-family:Arial,sans-serif; font-size:0.82rem; font-weight:600;
    transition:all 0.2s; white-space:nowrap;
  }
  .btn-download:hover { background:rgba(144,19,53,0.16); border-color:rgba(144,19,53,0.5); box-shadow:0 0 12px rgba(144,19,53,0.15); }
  .dl-arrow { font-size:0.65rem; opacity:0.7; transition:transform 0.2s; }
  .dl-wrap.open .dl-arrow { transform:rotate(180deg); }
  .dl-menu {
    display:none; position:absolute; top:calc(100% + 6px); right:0;
    background:var(--navy3); border:1px solid rgba(144,19,53,0.18);
    border-radius:10px; min-width:190px; z-index:9000;
    box-shadow:0 12px 36px rgba(0,0,0,0.45);
    overflow:hidden; animation:dlIn 0.15s ease;
  }
  @keyframes dlIn { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
  .dl-wrap.open .dl-menu { display:block; }
  .dl-item {
    display:flex; align-items:center; gap:0.65rem;
    padding:0.7rem 1rem; color:var(--white2);
    font-size:0.82rem; text-decoration:none; transition:background 0.15s;
    border-bottom:1px solid rgba(144,19,53,0.06);
  }
  .dl-item:last-child { border-bottom:none; }
  .dl-item:hover { background:rgba(144,19,53,0.07); color:var(--white); }
  .dl-item-icon { font-size:1.1rem; width:22px; text-align:center; flex-shrink:0; }
  .dl-item-info strong { display:block; font-size:0.8rem; font-weight:600; }
  .dl-item-info span   { display:block; font-size:0.68rem; color:var(--muted); margin-top:1px; }
  .pagination { display:flex; align-items:center; justify-content:center; gap:0.4rem; margin-top:1.5rem; }
  .page-btn {
    display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px;
    background:rgba(144,19,53,0.05); border:1px solid rgba(144,19,53,0.12); border-radius:8px;
    color:var(--muted); font-family:Arial,sans-serif; font-size:0.72rem; text-decoration:none; transition:all 0.2s;
  }
  .page-btn:hover { background:rgba(144,19,53,0.1); color:var(--white); }
  .page-btn.active { background:rgba(144,19,53,0.15); border-color:rgba(144,19,53,0.35); color:var(--cyan); }
  .page-btn.disabled { opacity:0.3; pointer-events:none; }
  .avatar-cell {
    width:34px; height:34px; border-radius:50%;
    background:linear-gradient(135deg,rgba(144,19,53,0.3),rgba(0,112,221,0.4));
    display:inline-flex; align-items:center; justify-content:center;
    font-family:Arial,sans-serif; font-weight:800; font-size:0.75rem;
    color:var(--cyan); text-transform:uppercase; flex-shrink:0;
  }
  .name-cell { display:flex; align-items:center; gap:0.75rem; }


  .action-btns { display:flex; gap:0.4rem; align-items:center; justify-content:flex-end; }
  .btn-action {
    display:inline-flex; align-items:center; justify-content:center;
    width:34px; height:34px; border-radius:8px; border:none; cursor:pointer;
    font-size:1rem; transition:all 0.2s; line-height:1; font-weight:700;
  }
  .btn-approve {
    background:rgba(0,87,63,0.1); border:1px solid rgba(0,87,63,0.25); color:var(--green);
  }
  .btn-approve:hover {
    background:rgba(0,87,63,0.22); border-color:rgba(0,87,63,0.5);
    box-shadow:0 0 10px rgba(0,87,63,0.3); transform:scale(1.1);
  }
  .btn-disapprove {
    background:rgba(220,53,69,0.1); border:1px solid rgba(220,53,69,0.25); color:var(--red);
  }
  .btn-disapprove:hover {
    background:rgba(220,53,69,0.22); border-color:rgba(220,53,69,0.5);
    box-shadow:0 0 10px rgba(220,53,69,0.3); transform:scale(1.1);
  }


  .confirm-overlay {
    display:none; position:fixed; inset:0; z-index:9999;
    background:rgba(255,255,255,0.9); backdrop-filter:blur(5px);
    align-items:center; justify-content:center;
  }
  .confirm-overlay.show { display:flex; }
  .confirm-modal {
    background:var(--navy3); border:1px solid rgba(144,19,53,0.15);
    border-radius:18px; padding:2rem 2.2rem; max-width:390px; width:90%;
    text-align:center; box-shadow:0 24px 70px rgba(0,0,0,0.55);
    animation:modalIn 0.2s ease;
  }
  @keyframes modalIn { from{transform:scale(0.9);opacity:0} to{transform:scale(1);opacity:1} }
  .confirm-icon  { font-size:2.6rem; margin-bottom:0.7rem; }
  .confirm-title { font-family:Arial,sans-serif; font-weight:700; font-size:1.05rem; color:var(--white); margin-bottom:0.35rem; }
  .confirm-body  { font-size:0.82rem; color:var(--muted); margin-bottom:1.6rem; line-height:1.55; }
  .confirm-body strong { color:var(--white); }
  .confirm-actions { display:flex; gap:0.75rem; justify-content:center; }
  .btn-cancel-modal {
    padding:0.55rem 1.3rem; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);
    border-radius:8px; color:var(--muted); font-family:Arial,sans-serif; font-size:0.83rem;
    cursor:pointer; transition:all 0.2s;
  }
  .btn-cancel-modal:hover { background:rgba(255,255,255,0.1); color:var(--white); }
  .btn-confirm-modal {
    padding:0.55rem 1.4rem; border-radius:8px; font-family:Arial,sans-serif;
    font-size:0.83rem; font-weight:600; cursor:pointer; transition:all 0.2s;
  }
  .btn-confirm-approve    { background:rgba(0,87,63,0.18); color:var(--green); border:1px solid rgba(0,87,63,0.4); }
  .btn-confirm-approve:hover { background:rgba(0,87,63,0.3); }
  .btn-confirm-disapprove { background:rgba(220,53,69,0.18); color:var(--red); border:1px solid rgba(220,53,69,0.4); }
  .btn-confirm-disapprove:hover { background:rgba(220,53,69,0.3); }
</style>


<div class="confirm-overlay" id="confirmOverlay">
  <div class="confirm-modal">
    <div class="confirm-icon"  id="confirmIcon"></div>
    <div class="confirm-title" id="confirmTitle"></div>
    <div class="confirm-body"  id="confirmBody"></div>
    <div class="confirm-actions">
      <button class="btn-cancel-modal" onclick="closeConfirm()">Cancel</button>
      <button class="btn-confirm-modal" id="confirmBtn" onclick="submitAction()">Confirm</button>
    </div>
  </div>
</div>


<form id="actionForm" method="POST" action="registered_users.php" style="display:none">
  <input type="hidden" name="action"  id="formAction">
  <input type="hidden" name="user_id" id="formUserId">
  <input type="hidden" name="search"  value="<?= htmlspecialchars($search) ?>">
  <input type="hidden" name="page"    value="<?= $page ?>">
</form>

<div class="toolbar fade-up">
  <form method="GET" style="display:contents">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>
      <input type="text" name="search" placeholder="Search by name, email, affiliation…" value="<?= htmlspecialchars($search) ?>" />
    </div>
    <button type="submit" class="btn btn-ghost" style="font-size:0.82rem;padding:0.6rem 1.2rem">Search</button>
    <?php if ($search): ?>
      <a href="registered_users.php" class="btn btn-ghost" style="font-size:0.82rem;padding:0.6rem 1.2rem">✕ Clear</a>
    <?php endif; ?>
  </form>
  <div class="count-badge">
    <strong><?= number_format($total_count) ?></strong> total registrations
  </div>
  <div class="dl-wrap" id="dlWrap">
    <button class="btn-download" onclick="toggleDl()">⬇ Download <span class="dl-arrow">▾</span></button>
    <div class="dl-menu">
      <a class="dl-item" href="download_users.php?type=registered&format=excel" target="_blank">
        <span class="dl-item-icon">📊</span>
        <div class="dl-item-info"><strong>Excel File</strong><span>Downloads as .xls (opens in Excel)</span></div>
      </a>
      <a class="dl-item" href="download_users.php?type=registered&format=pdf" target="_blank">
        <span class="dl-item-icon">📄</span>
        <div class="dl-item-info"><strong>PDF File</strong><span>Print / Save as PDF in browser</span></div>
      </a>
    </div>
  </div>
</div>

<div class="card fade-up fade-up-d1">
  <?php if ($rows_q->num_rows > 0): ?>
  <div style="overflow-x:auto;">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Affiliation</th>
          <th>Designation</th>
          <th>Email</th>
          <th>Contact No.</th>
          <th>Registered At</th>
          <th style="text-align:right;padding-right:1rem">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = $offset + 1;
        while ($row = $rows_q->fetch_assoc()):
          $nameJs = addslashes(htmlspecialchars($row['fullname'], ENT_QUOTES));
        ?>
        <tr>
          <td style="font-family:Arial,sans-serif;font-size:0.68rem;color:var(--muted)"><?= $i++ ?></td>
          <td>
            <div class="name-cell">
              <span style="font-weight:600;color:var(--white)"><?= htmlspecialchars($row['fullname']) ?></span>
            </div>
          </td>
          <td><?= htmlspecialchars($row['affiliation']) ?></td>
          <td><span class="badge badge-cyan"><?= htmlspecialchars($row['designation']) ?></span></td>
          <td style="font-size:0.8rem;color:var(--muted)"><?= htmlspecialchars($row['email']) ?></td>
          <td style="font-family:Arial,sans-serif;font-size:0.75rem"><?= htmlspecialchars($row['contactno'] ?: '—') ?></td>
          <td style="font-family:Arial,sans-serif;font-size:0.68rem;color:var(--gold);white-space:nowrap">
            <?= date('M d, Y', strtotime($row['registered_at'])) ?><br>
            <span style="color:var(--muted)"><?= date('g:i A', strtotime($row['registered_at'])) ?></span>
          </td>
          <td>
            <div class="action-btns">
              <button class="btn-action btn-approve"
                title="Approve user"
                onclick="openConfirm('approve', <?= (int)$row['id'] ?>, '<?= $nameJs ?>')">✔</button>
              <button class="btn-action btn-disapprove"
                title="Disapprove user"
                onclick="openConfirm('disapprove', <?= (int)$row['id'] ?>, '<?= $nameJs ?>')">✖</button>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <?php if ($total_pages > 1): ?>
  <div class="pagination">
    <a href="?page=<?= max(1,$page-1) ?>&search=<?= urlencode($search) ?>" class="page-btn <?= $page<=1?'disabled':'' ?>">‹</a>
    <?php for ($p = max(1,$page-2); $p <= min($total_pages,$page+2); $p++): ?>
      <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>" class="page-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
    <?php endfor; ?>
    <a href="?page=<?= min($total_pages,$page+1) ?>&search=<?= urlencode($search) ?>" class="page-btn <?= $page>=$total_pages?'disabled':'' ?>">›</a>
  </div>
  <?php endif; ?>

  <?php else: ?>
    <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;padding:5rem 2rem;text-align:center;min-height:320px;">
      <div style="font-size:5rem;margin-bottom:1.2rem;opacity:0.25;line-height:1;">📭</div>
      <div style="font-family:Arial,sans-serif;font-weight:800;font-size:1.3rem;color:var(--white);margin-bottom:0.5rem;">
        <?= $search ? 'No Results Found' : 'No Registered Users Yet' ?>
      </div>
      <div style="font-family:Arial,sans-serif;font-size:0.9rem;color:var(--muted);max-width:320px;line-height:1.6;">
        <?= $search ? 'No users matched <strong style=\"color:var(--white);\">&quot;' . htmlspecialchars($search) . '&quot;</strong>. Try a different keyword.' : 'Registrations will appear here once users sign up.' ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<script>
let pendingAction = null, pendingId = null;

function openConfirm(action, userId, name) {
  pendingAction = action;
  pendingId     = userId;
  const isApprove = action === 'approve';
  document.getElementById('confirmIcon').textContent  = isApprove ? '✅' : '❌';
  document.getElementById('confirmTitle').textContent = isApprove ? 'Approve User' : 'Disapprove User';
  document.getElementById('confirmBody').innerHTML =
    isApprove
      ? 'Move <strong>' + name + '</strong> to the <strong style="color:var(--green)">Approved Users</strong> list?'
      : 'Move <strong>' + name + '</strong> to the <strong style="color:var(--red)">Disapproved Users</strong> list?';
  const btn = document.getElementById('confirmBtn');
  btn.textContent = isApprove ? 'Yes, Approve' : 'Yes, Disapprove';
  btn.className = 'btn-confirm-modal ' + (isApprove ? 'btn-confirm-approve' : 'btn-confirm-disapprove');
  document.getElementById('confirmOverlay').classList.add('show');
}

function closeConfirm() {
  document.getElementById('confirmOverlay').classList.remove('show');
  pendingAction = pendingId = null;
}

function submitAction() {
  if (!pendingAction || !pendingId) return;
  document.getElementById('formAction').value  = pendingAction;
  document.getElementById('formUserId').value  = pendingId;
  document.getElementById('actionForm').submit();
}

document.getElementById('confirmOverlay').addEventListener('click', function(e) {
  if (e.target === this) closeConfirm();
});


function toggleDl() {
  document.getElementById('dlWrap').classList.toggle('open');
}
document.addEventListener('click', function(e) {
  const w = document.getElementById('dlWrap');
  if (w && !w.contains(e.target)) w.classList.remove('open');
});
</script>

<?php include '_layout_end.php'; ?>
