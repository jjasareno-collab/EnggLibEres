<?php
require_once 'auth_check.php';
require_once '../db_config.php';

$page_title  = 'Dashboard';
$active_page = 'dashboard';

$db = getDB();


$total_reg         = $db->query("SELECT COUNT(*) AS c FROM registrations")->fetch_assoc()['c'];
$today_reg         = $db->query("SELECT COUNT(*) AS c FROM registrations WHERE DATE(registered_at) = CURDATE()")->fetch_assoc()['c'];
$total_admins      = $db->query("SELECT COUNT(*) AS c FROM admin_users")->fetch_assoc()['c'];
$total_approved    = $db->query("SELECT COUNT(*) AS c FROM approved_users")->fetch_assoc()['c'];
$total_disapproved = $db->query("SELECT COUNT(*) AS c FROM disapproved_users")->fetch_assoc()['c'];


$recent = $db->query("SELECT fullname, affiliation, designation, email, registered_at FROM registrations ORDER BY registered_at DESC LIMIT 5");

$db->close();

include '_layout.php';
?>

<style>
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.25rem;
    margin-bottom: 2rem;
  }
  .stat-card {
    background: rgba(255,255,255,0.9);
    border: 1px solid rgba(144,19,53,0.1);
    border-radius: 16px;
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
    transition: border-color 0.25s, transform 0.25s;
  }
  .stat-card:hover { border-color: rgba(144,19,53,0.3); transform: translateY(-3px); }
  .stat-card::after {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(circle at 80% 20%, rgba(144,19,53,0.05) 0%, transparent 60%);
    pointer-events: none;
  }
  .stat-icon {
    font-size: 2rem;
    margin-bottom: 0.75rem;
    display: block;
  }
  .stat-label {
    font-family: Arial, sans-serif;
    font-size: 0.6rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 0.4rem;
  }
  .stat-value {
    font-family: Arial, sans-serif;
    font-weight: 900;
    font-size: 2.6rem;
    line-height: 1;
    background: linear-gradient(135deg, var(--cyan), var(--cyan2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .stat-value.gold {
    background: linear-gradient(135deg, var(--gold), var(--gold2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .stat-value.green {
    background: linear-gradient(135deg, #00573f, #00a67e);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .stat-value.red {
    background: linear-gradient(135deg, #dc3545, #f08090);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .stat-card.green-card { border-color: rgba(0,87,63,0.15); }
  .stat-card.green-card::after { background: radial-gradient(circle at 80% 20%, rgba(0,87,63,0.08) 0%, transparent 60%); }
  .stat-card.green-card:hover { border-color: rgba(0,87,63,0.35); }
  .stat-card.red-card { border-color: rgba(220,53,69,0.15); }
  .stat-card.red-card::after { background: radial-gradient(circle at 80% 20%, rgba(220,53,69,0.06) 0%, transparent 60%); }
  .stat-card.red-card:hover { border-color: rgba(220,53,69,0.35); }
  .stat-sub {
    font-size: 0.72rem;
    color: var(--muted);
    margin-top: 0.3rem;
  }

  .datetime-card {
    background: rgba(255,255,255,0.9);
    border: 1px solid rgba(245,166,35,0.15);
    border-radius: 16px;
    padding: 1.5rem 2rem;
    display: flex;
    align-items: center;
    gap: 2rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
  }
  .datetime-card::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(circle at 10% 50%, rgba(245,166,35,0.05) 0%, transparent 60%);
    pointer-events: none;
  }
  .dt-time {
    font-family: Arial, sans-serif;
    font-weight: 900;
    font-size: 2.8rem;
    background: linear-gradient(135deg, var(--gold), var(--gold2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
    letter-spacing: -0.02em;
  }
  .dt-right { flex: 1; }
  .dt-date {
    font-family: Arial, sans-serif;
    font-weight: 700;
    font-size: 1.1rem;
    color: var(--white);
  }
  .dt-day {
    font-family: Arial, sans-serif;
    font-size: 0.65rem;
    color: var(--muted);
    letter-spacing: 0.15em;
    text-transform: uppercase;
    margin-top: 0.2rem;
  }
  .dt-icon { font-size: 2.5rem; }

  .section-title {
    font-family: Arial, sans-serif;
    font-weight: 800;
    font-size: 1rem;
    color: var(--white);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.6rem;
  }
  .section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, rgba(144,19,53,0.2), transparent);
  }

  .empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--muted);
    font-family: Arial, sans-serif;
    font-size: 0.75rem;
    letter-spacing: 0.1em;
  }
  .empty-state .empty-icon { font-size: 2.5rem; margin-bottom: 0.75rem; display: block; opacity: 0.4; }
</style>


<div class="datetime-card fade-up">
  <span class="dt-icon">🕐</span>
  <div>
    <div class="dt-time" id="dashTime">00:00:00</div>
  </div>
  <div class="dt-right">
    <div class="dt-date" id="dashDate">Loading…</div>
    <div class="dt-day" id="dashDay">—</div>
  </div>
</div>


<div class="stats-grid">
  <div class="stat-card fade-up fade-up-d1">
    <span class="stat-icon">👥</span>
    <div class="stat-label">Total Registered Users</div>
    <div class="stat-value"><?= number_format($total_reg) ?></div>
    <div class="stat-sub">All-time registrations</div>
  </div>
  <div class="stat-card fade-up fade-up-d2">
    <span class="stat-icon">📅</span>
    <div class="stat-label">Registered Today</div>
    <div class="stat-value gold"><?= number_format($today_reg) ?></div>
    <div class="stat-sub">New entries today</div>
  </div>
  <div class="stat-card green-card fade-up fade-up-d3">
    <span class="stat-icon">✅</span>
    <div class="stat-label">Approved Users</div>
    <div class="stat-value green"><?= number_format($total_approved) ?></div>
    <div class="stat-sub"><a href="approved_users.php" style="color:inherit;text-decoration:none;opacity:0.7">View approved →</a></div>
  </div>
  <div class="stat-card red-card fade-up fade-up-d4">
    <span class="stat-icon">❌</span>
    <div class="stat-label">Disapproved Users</div>
    <div class="stat-value red"><?= number_format($total_disapproved) ?></div>
    <div class="stat-sub"><a href="disapproved_users.php" style="color:inherit;text-decoration:none;opacity:0.7">View disapproved →</a></div>
  </div>
</div>


<div class="card fade-up fade-up-d4">
  <div class="section-title">⚡ Recent Registrations</div>
  <?php if ($recent->num_rows > 0): ?>
  <div style="overflow-x:auto;">
    <table class="data-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Affiliation</th>
          <th>Designation</th>
          <th>Email</th>
          <th>Registered</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $recent->fetch_assoc()): ?>
        <tr>
          <td style="font-weight:600;color:var(--white)"><?= htmlspecialchars($row['fullname']) ?></td>
          <td><?= htmlspecialchars($row['affiliation']) ?></td>
          <td><span class="badge badge-cyan"><?= htmlspecialchars($row['designation']) ?></span></td>
          <td style="color:var(--muted);font-size:0.78rem"><?= htmlspecialchars($row['email']) ?></td>
          <td style="font-family:Arial,sans-serif;font-size:0.72rem;color:var(--gold)"><?= date('M d, Y g:i A', strtotime($row['registered_at'])) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div style="margin-top:1rem;text-align:right">
    <a href="registered_users.php" class="btn btn-ghost" style="font-size:0.8rem;padding:0.5rem 1rem;background:#fdba25;color:#262626;border-color:#fdba25;">View All →</a>
  </div>
  <?php else: ?>
    <div class="empty-state"><span class="empty-icon">📭</span>No registrations yet.</div>
  <?php endif; ?>
</div>

<script>
function updateDashClock() {
  const now    = new Date();
  let   h      = now.getHours();
  const ampm   = h >= 12 ? 'PM' : 'AM';
  h            = h % 12 || 12;
  const hStr   = String(h).padStart(2,'0');
  const m      = String(now.getMinutes()).padStart(2,'0');
  const s      = String(now.getSeconds()).padStart(2,'0');
  const days   = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
  const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
  document.getElementById('dashTime').textContent = `${hStr}:${m}:${s} ${ampm}`;
  document.getElementById('dashDate').textContent = `${months[now.getMonth()]} ${now.getDate()}, ${now.getFullYear()}`;
  document.getElementById('dashDay').textContent  = ` ${days[now.getDay()].toUpperCase()}`;
}
updateDashClock();
setInterval(updateDashClock, 1000);
</script>

<?php include '_layout_end.php'; ?>
