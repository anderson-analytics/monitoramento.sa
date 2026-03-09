<?php
session_start();
if (isset($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    if ($user === 'Qlik' && $pass === 'bi2023') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $user;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Usuário ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Monitoramento SA</title>
<link rel="icon" type="image/png" href="images/logoBF.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --bg:      #0f1117;
  --surface: #1a1b26;
  --primary: #7c6fff;
  --primary2:#6a5fe0;
  --text:    #e2e8f0;
  --text2:   #8892a4;
  --border:  #2a2b3d;
  --danger:  #f87171;
  --radius:  12px;
  --c1: #7c6fff;
  --c2: #a78bfa;
  --c3: #60a5fa;
}

body {
  font-family: 'Inter', sans-serif;
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

/* Subtle ambient background glow */
body::before {
  content: '';
  position: fixed;
  top: -30%;
  left: -20%;
  width: 60%;
  height: 60%;
  background: radial-gradient(ellipse, rgba(124,111,255,.08) 0%, transparent 70%);
  pointer-events: none;
}
body::after {
  content: '';
  position: fixed;
  bottom: -30%;
  right: -20%;
  width: 60%;
  height: 60%;
  background: radial-gradient(ellipse, rgba(96,165,250,.06) 0%, transparent 70%);
  pointer-events: none;
}

/* ── Animated border card ── */
.login-card {
  position: relative;
  border-radius: 22px;
  padding: 2px;
  overflow: hidden;
  width: 360px;
  box-shadow: 0 24px 80px rgba(0,0,0,.6), 0 0 0 1px rgba(255,255,255,.04);
}

.login-card::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 140px;
  height: 180%;
  background: linear-gradient(
    0deg,
    transparent,
    var(--c3),
    var(--c1),
    var(--c2),
    var(--c1),
    var(--c3),
    transparent
  );
  animation: borderSpin 4s linear infinite;
}

@keyframes borderSpin {
  from { transform: translate(-50%, -50%) rotateZ(0deg); }
  to   { transform: translate(-50%, -50%) rotateZ(360deg); }
}

.login-inner {
  position: relative;
  z-index: 1;
  background: var(--surface);
  border-radius: 20px;
  padding: 36px 32px 32px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 24px;
}

/* ── Logo ── */
.login-logo {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
}
.login-logo img {
  height: 38px;
  width: auto;
  object-fit: contain;
  filter: brightness(1.1);
}
.login-logo .brand {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--text2);
}

/* ── Divider ── */
.divider {
  width: 100%;
  height: 1px;
  background: var(--border);
}

/* ── Form ── */
.login-form {
  width: 100%;
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-group label {
  font-size: 11px;
  font-weight: 600;
  color: var(--text2);
  text-transform: uppercase;
  letter-spacing: .07em;
}

.form-group .input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}

.form-group .input-wrap svg {
  position: absolute;
  left: 11px;
  color: var(--text2);
  pointer-events: none;
  flex-shrink: 0;
}

.form-group input {
  width: 100%;
  padding: 10px 12px 10px 36px;
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: 10px;
  font-size: 13px;
  font-family: inherit;
  color: var(--text);
  outline: none;
  transition: border-color .15s, box-shadow .15s;
}

.form-group input:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(124,111,255,.15);
}

.form-group input::placeholder {
  color: var(--border);
}

/* ── Error ── */
.error-msg {
  display: flex;
  align-items: center;
  gap: 7px;
  background: rgba(248,113,113,.1);
  border: 1px solid rgba(248,113,113,.25);
  border-radius: 8px;
  padding: 9px 12px;
  font-size: 12px;
  color: var(--danger);
  width: 100%;
}

/* ── Submit ── */
.btn-login {
  width: 100%;
  padding: 11px;
  background: var(--primary);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 700;
  font-family: inherit;
  cursor: pointer;
  transition: background .15s, transform .1s, box-shadow .15s;
  letter-spacing: .02em;
  box-shadow: 0 4px 20px rgba(124,111,255,.3);
  margin-top: 2px;
}

.btn-login:hover {
  background: var(--primary2);
  box-shadow: 0 4px 28px rgba(124,111,255,.45);
}

.btn-login:active {
  transform: scale(.98);
}

/* ── Footer ── */
.login-footer {
  font-size: 11px;
  color: var(--text2);
  text-align: center;
  opacity: .6;
}
</style>
</head>
<body>

<div class="login-card">
  <div class="login-inner">

    <div class="login-logo">
      <img src="images/logo.png" alt="Logo">
      <span class="brand">Monitoramento SA</span>
    </div>

    <div class="divider"></div>

    <form class="login-form" method="POST" action="">

      <?php if ($error): ?>
      <div class="error-msg">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <div class="form-group">
        <label for="username">Usuário</label>
        <div class="input-wrap">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg>
          <input type="text" id="username" name="username" placeholder="ex: Qlik"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autocomplete="username">
        </div>
      </div>

      <div class="form-group">
        <label for="password">Senha</label>
        <div class="input-wrap">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
          <input type="password" id="password" name="password" placeholder="••••••"
                 autocomplete="current-password">
        </div>
      </div>

      <button type="submit" class="btn-login">Entrar</button>

    </form>

    <p class="login-footer">Section Access — Monitoramento</p>

  </div>
</div>

</body>
</html>
