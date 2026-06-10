<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($page_title ?? 'Admin') ?> — eResources Day 2026</title>
  
  
  
  <link rel="icon" type="image/png" href="../img/logo3.png" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --navy:   #ffffff;
      --navy2:  #f5f5f5;
      --navy3:  #eeeeee;
      --navy4:  #e0e0e0;
      --cyan:   #901335;
      --cyan2:  #6e0e27;
      --gold:   #fdba25;
      --gold2:  #ffe08a;
      --green:  #00573f;
      --green2: #003d2b;
      --white:  #262626;
      --white2: #444444;
      --muted:  #777777;
      --red:    #dc3545;
      --sidebar-w: 260px;
    }

    html, body { height: 100%; }
    body {
      font-family: Arial, sans-serif;
      background: var(--navy);
      color: var(--white);
      display: flex;
      overflow: hidden;
    }

    .bg-hex {
      position: fixed; inset: 0; z-index: 0;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='52' viewBox='0 0 60 52'%3E%3Cpolygon points='30,2 58,17 58,35 30,50 2,35 2,17' fill='none' stroke='rgba(144,19,53,0.04)' stroke-width='1'/%3E%3C/svg%3E");
      background-size: 60px 52px;
      animation: hexDrift 40s linear infinite;
      pointer-events: none;
    }
    @keyframes hexDrift { to { background-position: 60px 52px; } }

    .sidebar {
      width: var(--sidebar-w);
      min-height: 100vh;
      background: #ffffff;
      border-right: 1px solid rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      position: fixed;
      left: 0; top: 0; bottom: 0;
      z-index: 100;
      overflow-y: auto;
      overflow-x: hidden;
    }
    .sidebar::before {
      content: '';
      position: absolute; top: 0; right: 0;
      width: 1px; height: 100%;
      background: linear-gradient(to bottom, transparent, var(--gold), transparent);
      opacity: 0.4;
    }

    .sidebar-brand {
      padding: 1.4rem 1.5rem 1.4rem;
      border-bottom: 1px solid rgba(0,0,0,0.08);
    }
    .sidebar-logo {
      display: block;
      width: auto;
      max-width: 180px;
      height: auto;
      margin: 0 0 1rem 0;
      object-fit: contain;
      filter: drop-shadow(0 0 10px rgba(253,186,37,0.3));
    }
    .brand-mono {
      font-family: Arial, sans-serif;
      font-size: 0.58rem;
      letter-spacing: 0.22em;
      color: var(--gold);
      text-transform: uppercase;
      display: block;
      margin-bottom: 0.35rem;
    }
    .brand-name {
      font-family: Arial, sans-serif;
      font-weight: 900;
      font-size: 1.2rem;
      color: var(--white);
      line-height: 1.1;
    }
    .brand-name .e { color: var(--cyan); }
    .brand-year {
      font-family: Arial, sans-serif;
      font-weight: 900;
      font-size: 1.5rem;
      background: linear-gradient(135deg, var(--gold), var(--cyan));
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
      background-clip: text;
      display: block;
      line-height: 1;
    }
    .brand-sub {
      font-size: 0.68rem;
      color: var(--muted);
      margin-top: 0.3rem;
    }

    .sidebar-admin {
      padding: 1rem 1.5rem;
      border-bottom: 1px solid rgba(0,0,0,0.08);
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .admin-avatar {
      width: 36px; height: 36px;
      background: linear-gradient(135deg, var(--gold), #e5a81e);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-family: Arial, sans-serif;
      font-weight: 900;
      font-size: 0.9rem;
      color: #262626;
      flex-shrink: 0;
      text-transform: uppercase;
    }
    .admin-info { min-width: 0; }
    .admin-name {
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--white);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .admin-role {
      font-family: Arial, sans-serif;
      font-size: 0.58rem;
      color: var(--gold);
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }

    .sidebar-nav {
      flex: 1;
      padding: 1rem 0;
    }
    .nav-section-label {
      font-family: Arial, sans-serif;
      font-size: 0.55rem;
      letter-spacing: 0.22em;
      text-transform: uppercase;
      color: rgba(38,38,38,0.4);
      padding: 0.6rem 1.5rem 0.4rem;
    }
    .nav-item {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.72rem 1.5rem;
      color: var(--muted);
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 500;
      transition: all 0.2s;
      position: relative;
      border-left: 2px solid transparent;
      margin: 0.1rem 0;
    }
    .nav-item .nav-icon {
      font-size: 1rem;
      width: 20px;
      text-align: center;
      flex-shrink: 0;
      transition: transform 0.2s;
    }
    .nav-item:hover {
      color: var(--white);
      background: rgba(144,19,53,0.05);
      border-left-color: var(--gold);
    }
    .nav-item:hover .nav-icon { transform: scale(1.15); }
    .nav-item.active {
      color: var(--cyan);
      background: rgba(144,19,53,0.07);
      border-left-color: var(--gold);
      font-weight: 700;
    }
    .nav-item.active .nav-icon { filter: drop-shadow(0 0 6px rgba(144,19,53,0.3)); }
    .nav-item.signout {
      color: rgba(248,113,113,0.7);
      margin-top: 0.5rem;
    }
    .nav-item.signout:hover {
      color: var(--red);
      background: rgba(248,113,113,0.06);
      border-left-color: rgba(248,113,113,0.4);
    }

    .sidebar-footer {
      padding: 1rem 1.5rem;
      background: #262626;
      font-family: Arial, sans-serif;
      font-size: 0.58rem;
      color: rgba(255,255,255,0.5);
      letter-spacing: 0.08em;
    }


    .main {
      margin-left: var(--sidebar-w);
      flex: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      position: relative;
      z-index: 1;
      overflow-y: auto;
      overflow-x: hidden;
    }

    .topbar {
      background: rgba(255,255,255,0.97);
      backdrop-filter: blur(10px);
      border-bottom: 3px solid var(--gold);
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky; top: 0; z-index: 50;
    }
    .topbar-left h1 {
      font-family: Arial, sans-serif;
      font-weight: 800;
      font-size: 1.2rem;
      color: var(--white);
    }
    .topbar-left .breadcrumb {
      font-family: Arial, sans-serif;
      font-size: 0.6rem;
      color: var(--muted);
      letter-spacing: 0.12em;
      margin-top: 0.1rem;
    }
    .topbar-right {
      display: flex;
      align-items: center;
      gap: 1rem;
      font-family: Arial, sans-serif;
      font-size: 0.68rem;
      color: var(--muted);
    }
    .live-time {
      background: rgba(144,19,53,0.07);
      border: 1px solid rgba(144,19,53,0.2);
      border-radius: 8px;
      padding: 0.4rem 0.75rem;
      color: var(--cyan);
      letter-spacing: 0.08em;
    }

    .page-content {
      padding: 2rem;
      flex: 1;
    }

  
    .card {
      background: rgba(255,255,255,0.9);
      border: 1px solid rgba(144,19,53,0.1);
      border-radius: 16px;
      padding: 1.5rem;
      backdrop-filter: blur(8px);
      position: relative;
      overflow: hidden;
    }
    .card::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0;
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
    }

    .alert {
      border-radius: 10px;
      padding: 0.85rem 1rem;
      font-size: 0.82rem;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }
    .alert-error   { background: rgba(220,53,69,0.08); border: 1px solid rgba(220,53,69,0.3); color: var(--red); }
    .alert-success { background: rgba(0,87,63,0.07); border: 1px solid rgba(0,87,63,0.25); color: var(--green); }

   
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1.2rem; }
    .form-group label {
      font-family: Arial, sans-serif;
      font-size: 0.62rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--muted);
    }
    .form-group:focus-within label { color: var(--cyan); }
    .form-control {
      background: rgba(144,19,53,0.03);
      border: 1px solid rgba(144,19,53,0.12);
      border-radius: 10px;
      padding: 0.8rem 1rem;
      color: var(--white);
      font-family: Arial, sans-serif;
      font-size: 0.9rem;
      outline: none;
      transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
      width: 100%;
    }
    .form-control::placeholder { color: rgba(108,117,125,0.5); }
    .form-control:focus {
      border-color: rgba(144,19,53,0.4);
      background: rgba(144,19,53,0.04);
      box-shadow: 0 0 0 3px rgba(144,19,53,0.08);
    }
    select.form-control option { background: var(--navy2); }

   
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 50px;
      font-family: Arial, sans-serif;
      font-weight: 700;
      font-size: 0.88rem;
      cursor: pointer;
      transition: all 0.25s;
      text-decoration: none;
    }
    .btn-primary {
      background: var(--cyan);
      color: #ffffff;
    }
    .btn-primary:hover { background: var(--cyan2); transform: translateY(-2px); box-shadow: 0 8px 30px rgba(144,19,53,0.35); }
    .btn-danger {
      background: rgba(220,53,69,0.1);
      border: 1px solid rgba(220,53,69,0.3);
      color: var(--red);
    }
    .btn-danger:hover { background: rgba(220,53,69,0.18); transform: translateY(-1px); }
    .btn-ghost {
      background: rgba(144,19,53,0.06);
      border: 1px solid rgba(144,19,53,0.2);
      color: var(--cyan);
    }
    .btn-ghost:hover { background: rgba(144,19,53,0.12); transform: translateY(-1px); }
    .btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none !important; }

   
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th {
      font-family: Arial, sans-serif;
      font-size: 0.6rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--muted);
      padding: 0.75rem 1rem;
      text-align: left;
      border-bottom: 1px solid rgba(144,19,53,0.1);
      white-space: nowrap;
    }
    .data-table td {
      padding: 0.85rem 1rem;
      font-size: 0.84rem;
      border-bottom: 1px solid rgba(144,19,53,0.05);
      color: var(--white2);
      vertical-align: middle;
    }
    .data-table tr:last-child td { border-bottom: none; }
    .data-table tbody tr { transition: background 0.15s; }
    .data-table tbody tr:hover { background: rgba(144,19,53,0.03); }

    .badge {
      display: inline-block;
      padding: 0.25rem 0.65rem;
      border-radius: 50px;
      font-family: Arial, sans-serif;
      font-size: 0.6rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }
    .badge-cyan  { background: rgba(144,19,53,0.1); color: var(--cyan); border: 1px solid rgba(144,19,53,0.2); }
    .badge-gold  { background: rgba(245,166,35,0.12); color: var(--gold); border: 1px solid rgba(245,166,35,0.2); }


    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(18px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .fade-up { animation: fadeUp 0.45s ease both; }
    .fade-up-d1 { animation-delay: 0.05s; }
    .fade-up-d2 { animation-delay: 0.1s; }
    .fade-up-d3 { animation-delay: 0.15s; }
    .fade-up-d4 { animation-delay: 0.2s; }
    .fade-up-d5 { animation-delay: 0.25s; }

 
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: rgba(144,19,53,0.3); border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(144,19,53,0.6); }

    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .main { margin-left: 0; }
    }
  </style>
</head>
<body>
<div class="bg-hex"></div>


<aside class="sidebar">
  <div class="sidebar-brand">
    <img src="../img/logo5.png" alt="eResources Day Logo" class="sidebar-logo" />
   
    <div class="brand-name"><span class="e">e</span>Resources Day</div>
    <span class="brand-year">2026</span>
    <p class="brand-sub">UP College of Engineering Libraries</p>
  </div>

  <div class="sidebar-admin">
    <div class="admin-avatar"><?= substr($_SESSION['admin_name'] ?? 'A', 0, 1) ?></div>
    <div class="admin-info">
      <div class="admin-name"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Administrator') ?></div>
      <div class="admin-role">Admin</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="dashboard.php" class="nav-item <?= ($active_page??'') === 'dashboard' ? 'active' : '' ?>">
      <span class="nav-icon">📊</span> Dashboard
    </a>
    <a href="registered_users.php" class="nav-item <?= ($active_page??'') === 'users' ? 'active' : '' ?>">
      <span class="nav-icon">👥</span> Registered Users
    </a>
    <a href="approved_users.php" class="nav-item <?= ($active_page??'') === 'approved' ? 'active' : '' ?>" style="<?= ($active_page??'') === 'approved' ? '' : 'color:var(--green)' ?>">
      <span class="nav-icon">✅</span> Approved Users
    </a>
    <a href="disapproved_users.php" class="nav-item <?= ($active_page??'') === 'disapproved' ? 'active' : '' ?>" style="<?= ($active_page??'') === 'disapproved' ? '' : 'color:rgba(248,113,113,0.6)' ?>">
      <span class="nav-icon">❌</span> Disapproved Users
    </a>

    <div class="nav-section-label">Account</div>
    <a href="add_account.php" class="nav-item <?= ($active_page??'') === 'add_account' ? 'active' : '' ?>">
      <span class="nav-icon">➕</span> Add Account
    </a>
    <a href="account_settings.php" class="nav-item <?= ($active_page??'') === 'settings' ? 'active' : '' ?>">
      <span class="nav-icon">⚙️</span> Account Settings
    </a>

    <div class="nav-section-label">System</div>
    <a href="signout.php" class="nav-item signout">
      <span class="nav-icon">🚪</span> Sign Out
    </a>
  </nav>

  <div class="sidebar-footer">© 2026 UP College of Engineering Libraries</div>
</aside>


<main class="main">
  <div class="topbar">
    <div class="topbar-left">
      <h1><?= htmlspecialchars($page_title ?? 'Admin') ?></h1>
      
    </div>
    <div class="topbar-right">
      <span class="live-time" id="liveTime">Loading…</span>
    </div>
  </div>
  <div class="page-content">
