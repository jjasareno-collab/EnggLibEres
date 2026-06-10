<?php
session_start();

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: admin/dashboard.php');
    exit;
}

require_once 'db_config.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id, username, password, full_name FROM admin_users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            
            $storedPassword = $row['password'];
            $isHashed = strlen($storedPassword) >= 60 && str_starts_with($storedPassword, '$2');
            $passwordOk = $isHashed
                ? password_verify($password, $storedPassword)
                : ($password === $storedPassword);

           
            if ($passwordOk && !$isHashed) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $upg = $db->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                $upg->bind_param('si', $newHash, $row['id']);
                $upg->execute();
            }

            if ($passwordOk) {
               
                $upd = $db->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
                $upd->bind_param('i', $row['id']);
                $upd->execute();

               
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = $row['id'];
                $_SESSION['admin_username']  = $row['username'];
                $_SESSION['admin_name']      = $row['full_name'];

                header('Location: admin/dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            $error = 'Invalid username or password.';
        }
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login — eResources Day 2026</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;600;700;800;900&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300&family=Share+Tech+Mono&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/chatbot.css" />
   <link rel="icon" type="image/png" href="img/logo3.png" />
  <style>
   
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --maroon:  #901335;
      --maroon2: #6e0e27;
      --gold:    #fdba25;
      --gold2:   #ffe08a;
      --green:   #00573f;
      --white:   #ffffff;
      --dark:    #212529;
      --muted:   #6c757d;
      --red:     #dc3545;
      --light:   #f8f9fa;
    }
    html { scroll-behavior: smooth; }
    body {
      font-family: Arial, sans-serif !important;
      background: #ffffff;
      color: var(--dark);
      min-height: 100vh;
      overflow-x: hidden;
      display: flex;
      flex-direction: column;
    }

 
    .reg-grid-bg {
      position: fixed; inset: 0;
      background-image: radial-gradient(rgba(144,19,53,0.05) 1px, transparent 1px);
      background-size: 40px 40px;
      z-index: 0; pointer-events: none;
    }
    .reg-glow-1 {
      position: fixed;
      width: 500px; height: 500px;
      top: -100px; left: -100px;
      background: radial-gradient(circle, rgba(144,19,53,0.05) 0%, transparent 70%);
      pointer-events: none; z-index: 0;
    }
    .reg-glow-2 {
      position: fixed;
      width: 400px; height: 400px;
      bottom: -80px; right: -80px;
      background: radial-gradient(circle, rgba(253,186,37,0.06) 0%, transparent 70%);
      pointer-events: none; z-index: 0;
    }

    .top-bar {
      position: fixed; top: 0; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg, #901335, #fdba25, #901335);
      background-size: 200% 100%;
      animation: barSlide 3s linear infinite;
      z-index: 100;
    }
    @keyframes barSlide {
      0%   { background-position: 0% 0%; }
      100% { background-position: 200% 0%; }
    }


    .login-page {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 2rem 1.5rem;
    }

   
    .login-brand {
      text-align: center;
      margin-bottom: 2.5rem;
      animation: fadeSlideUp 0.7s ease both;
    }
    .brand-eyebrow {
      font-family: Arial, sans-serif;
      font-size: 0.65rem;
      letter-spacing: 0.25em;
      text-transform: uppercase;
      color: var(--maroon);
      opacity: 0.8;
      margin-bottom: 0.6rem;
      display: block;
    }
    .brand-title {
      font-family: Arial, sans-serif;
      font-size: clamp(1.5rem, 4vw, 2.2rem);
      font-weight: 900;
      color: var(--dark);
      line-height: 1.1;
      margin-bottom: 0.3rem;
    }
    .brand-title .e { color: var(--maroon); }
    .brand-title .res { color: #901335; }
    .brand-title .year {
      font-size: clamp(1.8rem, 5vw, 2.8rem);
      color: #901335;
      display: block;
      line-height: 1;
    }
    .brand-sub {
      font-family: Arial, sans-serif;
      font-size: 0.82rem;
      color: var(--muted);
      margin-top: 0.4rem;
    }


    .login-card {
      background: #ffffff;
      border: 1px solid rgba(144,19,53,0.12);
      border-radius: 22px;
      padding: 2.8rem 2.5rem;
      width: 100%;
      max-width: 440px;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 40px rgba(144,19,53,0.08), 0 2px 12px rgba(0,0,0,0.06);
      animation: fadeSlideUp 0.8s 0.1s ease both;
    }

    .login-card::before {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(135deg, rgba(144,19,53,0.03) 0%, transparent 50%, rgba(253,186,37,0.03) 100%);
      border-radius: 22px;
      pointer-events: none; z-index: 0;
    }

    .card-scan {
      position: absolute; top: 0; left: 0; width: 100%; height: 100%;
      background: linear-gradient(to bottom, transparent 0%, rgba(253,186,37,0.03) 50%, transparent 100%);
      animation: scanDown 8s ease-in-out infinite;
      pointer-events: none; z-index: 0;
    }
    @keyframes scanDown {
      0%, 100% { opacity: 0; transform: translateY(-100%); }
      50%       { opacity: 1; transform: translateY(100%); }
    }

    
    .corner {
      position: absolute;
      width: 16px; height: 16px;
      border-color: rgba(144,19,53,0.3);
      border-style: solid;
      z-index: 2;
      transition: border-color 0.3s;
    }
    .login-card:hover .corner { border-color: #fdba25; }
    .corner.tl { top: 10px; left: 10px;  border-width: 2px 0 0 2px; border-radius: 4px 0 0 0; }
    .corner.tr { top: 10px; right: 10px; border-width: 2px 2px 0 0; border-radius: 0 4px 0 0; }
    .corner.bl { bottom: 10px; left: 10px;  border-width: 0 0 2px 2px; border-radius: 0 0 0 4px; }
    .corner.br { bottom: 10px; right: 10px; border-width: 0 2px 2px 0; border-radius: 0 0 4px 0; }


    .card-header {
      position: relative; z-index: 2;
      text-align: center;
      margin-bottom: 2rem;
    }
    .card-header-mono {
      font-family: Arial, sans-serif;
      font-size: 0.62rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--maroon);
      display: block;
      margin-bottom: 0.5rem;
    }
    .card-header h2 {
      font-family: Arial, sans-serif;
      font-size: 1.3rem;
      font-weight: 900;
      color: var(--dark);
      margin-bottom: 0.25rem;
    }
    .card-header p {
      font-size: 0.8rem;
      color: var(--muted);
    }

    .card-divider {
      height: 2px;
      background: linear-gradient(90deg, #901335, rgba(144,19,53,0.05));
      border-radius: 1px;
      margin: 0 0 2rem;
    }

  
    .alert {
      position: relative; z-index: 2;
      border-radius: 10px;
      padding: 0.85rem 1rem;
      font-family: Arial, sans-serif;
      font-size: 0.75rem;
      letter-spacing: 0.04em;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.6rem;
      animation: alertPop 0.35s cubic-bezier(.34,1.56,.64,1) both;
    }
    @keyframes alertPop {
      from { opacity: 0; transform: scale(0.95) translateY(-6px); }
      to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    .alert-error {
      background: rgba(248,113,113,0.08);
      border: 1px solid rgba(248,113,113,0.3);
      color: var(--red);
    }
    .alert-success {
      background: rgba(0,87,63,0.08);
      border: 1px solid rgba(0,87,63,0.3);
      color: var(--green);
    }

   
    .login-form {
      display: flex;
      flex-direction: column;
      gap: 1.3rem;
      position: relative; z-index: 2;
    }
    .form-field {
      display: flex;
      flex-direction: column;
      gap: 0;
    }
    .form-field label {
      font-family: Arial, sans-serif;
      font-size: 0.62rem;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 0.5rem;
      transition: color 0.25s;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }
    .form-field:focus-within label { color: var(--maroon); }

    .input-wrap {
      position: relative;
    }
    .input-wrap::before {
      content: '';
      position: absolute;
      left: 0; top: 0; bottom: 0;
      width: 2px;
      background: #fdba25;
      border-radius: 2px 0 0 2px;
      transform: scaleY(0);
      transform-origin: top;
      transition: transform 0.3s ease;
    }
    .form-field:focus-within .input-wrap::before { transform: scaleY(1); }

    .form-field input {
      width: 100%;
      background: #ffffff;
      border: 1px solid rgba(144,19,53,0.15);
      border-left: none;
      border-radius: 0 10px 10px 0;
      padding: 0.88rem 2.8rem 0.88rem 1.1rem;
      color: var(--dark);
      font-family: Arial, sans-serif;
      font-size: 0.95rem;
      outline: none;
      transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
    }
    .form-field input::placeholder { color: #adb5bd; }
    .form-field input:focus {
      border-color: #fdba25;
      background: rgba(253,186,37,0.03);
      box-shadow: 0 0 0 3px rgba(253,186,37,0.15), 0 0 16px rgba(253,186,37,0.06);
    }
    .form-field input.error-input {
      border-color: rgba(248,113,113,0.5);
      background: rgba(248,113,113,0.04);
    }

    .input-icon {
      position: absolute;
      right: 0.9rem; top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 1rem;
      color: var(--muted);
      transition: color 0.2s;
      user-select: none;
      z-index: 2;
    }
    .input-icon:hover { color: var(--maroon); }

   
    .form-extras {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: -0.3rem;
      position: relative; z-index: 2;
    }
    .remember-label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-family: Arial, sans-serif;
      font-size: 0.78rem;
      color: var(--muted);
      cursor: pointer;
      user-select: none;
    }
    .remember-label input[type="checkbox"] {
      appearance: none;
      width: 16px; height: 16px;
      border: 1px solid rgba(144,19,53,0.25);
      border-radius: 4px;
      background: transparent;
      cursor: pointer;
      transition: all 0.2s;
      flex-shrink: 0;
    }
    .remember-label input[type="checkbox"]:checked {
      background: var(--maroon);
      border-color: var(--maroon);
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 12 12' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M2 6l3 3 5-5' stroke='%23fff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
      background-size: 10px;
      background-repeat: no-repeat;
      background-position: center;
    }


    .login-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.6rem;
      padding: 1rem 2rem;
      background: #fdba25;
      color: #262626;
      font-family: Arial, sans-serif;
      font-weight: 900;
      font-size: 0.95rem;
      letter-spacing: 0.05em;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      width: 100%;
      transition: transform 0.25s, box-shadow 0.25s, opacity 0.25s, background 0.25s;
      position: relative;
      overflow: hidden;
      margin-top: 0.5rem;
      z-index: 2;
    }
    .login-btn::before {
      position: absolute; top:-50%; left:-60%;
      width:40%; height:200%;
      content: '';
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
      transform: skewX(-20deg);
      animation: shimmer 2.5s linear infinite;
    }
    @keyframes shimmer { 0%{left:-60%} 100%{left:140%} }
    .login-btn:hover {
      background: #e0a31e;
      transform: translateY(-3px);
      box-shadow: 0 10px 40px rgba(253,186,37,0.45);
    }
    .login-btn:active { transform: translateY(0); }
    .login-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
    .btn-arrow { transition: transform 0.3s; display: inline-block; font-style: normal; }
    .login-btn:hover .btn-arrow { transform: translateX(4px); }

 
    .back-link {
      text-align: center;
      margin-top: 2rem;
      font-family: Arial, sans-serif;
      font-size: 0.68rem;
      color: var(--muted);
      letter-spacing: 0.08em;
      position: relative; z-index: 2;
    }
    .back-link a {
      color: var(--maroon);
      text-decoration: none;
      transition: color 0.2s;
    }
    .back-link a:hover { color: var(--green); }

    
    .login-footer {
      margin-top: 2rem;
      font-family: Arial, sans-serif;
      font-size: 0.72rem;
      color: var(--muted);
      text-align: center;
      letter-spacing: 0.05em;
      animation: fadeSlideUp 1s 0.3s ease both;
    }


    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes shake {
      0%,100% { transform: translateX(0); }
      18%     { transform: translateX(-8px); }
      36%     { transform: translateX(7px); }
      54%     { transform: translateX(-5px); }
      72%     { transform: translateX(4px); }
      90%     { transform: translateX(-2px); }
    }
    .shake { animation: shake 0.45s ease both !important; }

   
    .form-field input,
    .form-field input:hover,
    .form-field input:focus { cursor: text !important; caret-color: var(--maroon) !important; }
    .remember-label input[type="checkbox"] { cursor: pointer !important; }
    .login-btn,
    .input-icon,
    .back-link a { cursor: pointer !important; }

    @media (max-width: 480px) {
      .login-card { padding: 2rem 1.5rem; border-radius: 16px; }
    }
  </style>
</head>
<body>

<div class="top-bar"></div>
<div class="reg-grid-bg"></div>
<div class="reg-glow-1"></div>
<div class="reg-glow-2"></div>

<div class="login-page">


  <div class="login-brand">

    <h1 class="brand-title">
      <span class="e">e</span><span class="res">Resources Day</span>
      <span class="year">2026</span>
    </h1>
    <p class="brand-sub">UP Diliman College of Engineering Library</p>
  </div>


  <div class="login-card" id="loginCard">
    <div class="card-scan"></div>
    <div class="corner tl"></div>
    <div class="corner tr"></div>
    <div class="corner bl"></div>
    <div class="corner br"></div>

    <div class="card-header">
     
      <h2>Admin Login</h2>
      <p>Restricted area — authorized personnel only</p>
    </div>
    <div class="card-divider"></div>

    <?php if ($error): ?>
      <div class="alert alert-error" id="alertMsg">
        <span>⚠</span>
        <span><?= htmlspecialchars($error) ?></span>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success">
        <span>✓</span>
        <span><?= htmlspecialchars($success) ?></span>
      </div>
    <?php endif; ?>

    <form class="login-form" method="POST" action="login.php" id="loginForm">

     
      <div class="form-field">
        <label for="username">
          <span>👤</span> Username
        </label>
        <div class="input-wrap">
          <input
            type="text"
            id="username"
            name="username"
            placeholder="Enter username"
            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
            autocomplete="username"
            required
          />
        </div>
      </div>

  
      <div class="form-field">
        <label for="password">
          <span>🔑</span> Password
        </label>
        <div class="input-wrap">
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter password"
            autocomplete="current-password"
            required
          />
          <span class="input-icon" id="togglePass" title="Show/hide password">👁</span>
        </div>
      </div>

     
      <div class="form-extras">
        <label class="remember-label">
          <input type="checkbox" name="remember" id="remember" />
          Remember me
        </label>
      </div>

     
      <button type="submit" class="login-btn" id="loginBtn">
        <span>Access Dashboard</span>
        <i class="btn-arrow">→</i>
      </button>

    </form>

    <div class="back-link">
      <a href="index.php">← Back to main site</a>
    </div>
  </div>

 

<script>

document.getElementById('togglePass').addEventListener('click', function () {
  const inp = document.getElementById('password');
  if (inp.type === 'password') {
    inp.type = 'text';
    this.textContent = '🙈';
  } else {
    inp.type = 'password';
    this.textContent = '👁';
  }
});


<?php if ($error): ?>
(function () {
  const card = document.getElementById('loginCard');
  card.classList.add('shake');
  card.addEventListener('animationend', () => card.classList.remove('shake'), { once: true });
})();
<?php endif; ?>

document.getElementById('loginForm').addEventListener('submit', function () {
  const btn = document.getElementById('loginBtn');
  btn.disabled = true;
  btn.innerHTML = '<span>Authenticating…</span>';
});
</script>

</body>
</html>
