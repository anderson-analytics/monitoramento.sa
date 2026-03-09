<?php session_start(); if (!isset($_SESSION['logged_in'])) { header('Location: login.php'); exit; } ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Relatório por Usuário — Monitoramento</title>
<link rel="icon" type="image/png" href="images/logoBF.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --bg:       #0f1117;
  --surface:  #1a1b26;
  --sidebar:  #111119;
  --sidebar2: #22223a;
  --primary:  #7c6fff;
  --primary2: #6a5fe0;
  --text:     #e2e8f0;
  --text2:    #8892a4;
  --border:   #2a2b3d;
  --radius:   12px;
  --shadow:   0 1px 4px rgba(0,0,0,.4), 0 4px 20px rgba(0,0,0,.3);
  --success:  #4ade80;
  --info:     #60a5fa;
  --warning:  #fbbf24;
  --danger:   #f87171;
}
body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); display: flex; height: 100vh; overflow: hidden; }

/* Sidebar */
.sidebar { width: 64px; background: var(--sidebar); display: flex; flex-direction: column; align-items: center; padding: 20px 0; gap: 8px; z-index: 100; }
.sidebar .logo { width: 36px; height: 36px; background: var(--primary); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
.sidebar .logo svg { color: #fff; }
.nav-item { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #888; transition: .15s; position: relative; text-decoration: none; }
.nav-item:hover, .nav-item.active { background: var(--sidebar2); color: #fff; }
.nav-item.active::before { content: ''; position: absolute; left: -12px; top: 50%; transform: translateY(-50%); width: 4px; height: 20px; background: var(--primary); border-radius: 0 4px 4px 0; }
.nav-sep { flex: 1; }
.nav-item.logout:hover { background: rgba(248,113,113,.15) !important; color: var(--danger) !important; }

/* ── Scrollbars ── */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: var(--bg); }
::-webkit-scrollbar-thumb { background: var(--info); border-radius: 99px; }
::-webkit-scrollbar-thumb:hover { background: #3b8ef7; }
* { scrollbar-width: thin; scrollbar-color: var(--info) var(--bg); }

/* Layout */
.main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
.topbar { background: var(--surface); border-bottom: 1px solid var(--border); padding: 10px 28px; display: flex; align-items: center; gap: 16px; position: relative; }
.topbar-logo { height: 30px; width: auto; object-fit: contain; display: block; }
.topbar-center { position: absolute; left: 50%; transform: translateX(-50%); font-size: 16px; font-weight: 700; color: var(--text); pointer-events: none; }
.content { flex: 1; overflow-y: auto; padding: 24px 28px; display: flex; flex-direction: column; gap: 20px; }

/* Toolbar */
.toolbar-bar { background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow); padding: 16px 20px; display: flex; align-items: center; gap: 12px; }
.search-wrap { position: relative; flex: 1; max-width: 420px; }
.search-wrap svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text2); pointer-events: none; }
.search-wrap input { width: 100%; padding: 9px 12px 9px 34px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; font-family: inherit; outline: none; transition: border-color .15s; background: var(--surface); color: var(--text); }
.search-wrap input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(108,99,255,.12); }
.result-count { font-size: 13px; color: var(--text2); margin-left: auto; }

/* Cards grid */
.cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px; }

/* User card */
.user-card {
  background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow);
  overflow: hidden; display: flex; flex-direction: column; transition: box-shadow .15s;
}
.user-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.12); }

.card-header {
  padding: 10px 14px; display: flex; align-items: center; gap: 10px;
  border-bottom: 1px solid var(--border);
}
.card-avatar {
  width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center;
  justify-content: center; font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0;
}
.card-user { flex: 1; min-width: 0; }
.card-username { font-size: 13px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.card-meta { font-size: 10px; color: var(--text2); margin-top: 1px; }
.card-badge {
  background: var(--primary); color: #fff; border-radius: 99px;
  font-size: 10px; font-weight: 700; padding: 2px 7px; flex-shrink: 0;
}

.card-apps {
  padding: 10px 14px; display: flex; flex-direction: column; gap: 7px;
  max-height: 220px; overflow-y: auto;
}
.card-apps::-webkit-scrollbar { width: 4px; }
.card-apps::-webkit-scrollbar-track { background: transparent; }
.card-apps::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }

.app-row { display: flex; flex-direction: column; gap: 3px; }
.app-name-row { display: flex; align-items: center; gap: 5px; }
.app-icon { color: var(--text2); flex-shrink: 0; }
.app-label { font-size: 12px; font-weight: 600; flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.app-count { font-size: 10px; font-weight: 600; background: #2d2260; color: var(--primary); border-radius: 99px; padding: 1px 6px; flex-shrink: 0; }

.aba-list { display: flex; flex-wrap: wrap; gap: 3px; padding-left: 18px; }
.aba-tag { font-size: 10px; background: var(--bg); border: 1px solid var(--border); border-radius: 6px; padding: 1px 6px; color: var(--text2); white-space: nowrap; }

/* Empty / Loading */
.empty-state { padding: 80px 20px; text-align: center; color: var(--text2); }
.empty-state svg { opacity: .25; margin-bottom: 16px; display: block; margin-left: auto; margin-right: auto; }
.empty-state p { font-size: 14px; }
.loading { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 80px 20px; color: var(--text2); font-size: 14px; }
@keyframes spin { to { transform: rotate(360deg); } }
.spinner { width: 20px; height: 20px; border: 2px solid var(--border); border-top-color: var(--primary); border-radius: 50%; animation: spin .7s linear infinite; }
</style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
  <div class="logo">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
  </div>
  <a class="nav-item" href="index.php" title="Section Access">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
  </a>
  <a class="nav-item" href="perfis.php" title="Perfil">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
  </a>
  <a class="nav-item" href="aplicacoes.php" title="Aplicações">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
  </a>
  <a class="nav-item active" href="relatorio.php" title="Relatórios">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
  </a>
  <div class="nav-sep"></div>
  <a class="nav-item" href="#" title="Configurações">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 0-14.14 0M4.93 19.07a10 10 0 0 0 14.14 0"/></svg>
  </a>
  <a class="nav-item logout" href="logout.php" title="Sair">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
  </a>
</aside>

<!-- Main -->
<div class="main">
  <header class="topbar">
    <img src="images/logo.png" alt="Logo" class="topbar-logo">
    <span class="topbar-center">Liberações por Usuário</span>
  </header>

  <div class="content">

    <!-- Toolbar -->
    <div class="toolbar-bar">
      <div class="search-wrap">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="searchInput" placeholder="Buscar por usuário…" autofocus>
      </div>
      <span class="result-count" id="resultCount"></span>
    </div>

    <!-- Cards -->
    <div id="cardsGrid" class="cards-grid">
      <div class="loading"><div class="spinner"></div> Carregando…</div>
    </div>

  </div>
</div>

<script>
const COLORS = ['#6c63ff','#3b82f6','#22c55e','#f59e0b','#ef4444','#8b5cf6','#14b8a6','#f97316'];
function colorFor(str) {
  let h = 0;
  for (const c of String(str)) h = (h * 31 + c.charCodeAt(0)) % COLORS.length;
  return COLORS[h];
}
function initials(str) {
  return String(str).split(/[\s._@-]/).map(p => p[0] || '').join('').toUpperCase().slice(0, 2) || '?';
}
function esc(v) {
  return String(v ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

let allData = [];

async function load(search = '') {
  const grid = document.getElementById('cardsGrid');
  grid.innerHTML = '<div class="loading"><div class="spinner"></div> Carregando…</div>';

  const url = 'api.php?' + new URLSearchParams({action: 'relatorio_usuarios', search});
  const res  = await fetch(url);
  allData    = await res.json();

  render(allData);
}

function render(data) {
  const grid = document.getElementById('cardsGrid');
  document.getElementById('resultCount').textContent =
    data.length ? `${data.length} usuário(s) encontrado(s)` : '';

  if (!data.length) {
    grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1">
      <svg width="56" height="56" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <p>Nenhum usuário encontrado</p>
    </div>`;
    return;
  }

  grid.innerHTML = data.map(u => {
    const color = colorFor(u.IDUSUARIO);
    const ini   = initials(u.IDUSUARIO);
    const nApps = u.aplicacoes.length;

    const appsHtml = u.aplicacoes.map(app => {
      const abasHtml = app.abas.length
        ? `<div class="aba-list">${app.abas.map(a => `<span class="aba-tag">${esc(a)}</span>`).join('')}</div>`
        : '';
      return `
        <div class="app-row">
          <div class="app-name-row">
            <svg class="app-icon" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
            <span class="app-label" title="${esc(app.nome)}">${esc(app.nome)}</span>
            <span class="app-count">${app.qtd}</span>
          </div>
          ${abasHtml}
        </div>`;
    }).join('');

    return `
      <div class="user-card">
        <div class="card-header">
          <div class="card-avatar" style="background:${color}">${ini}</div>
          <div class="card-user">
            <div class="card-username" title="${esc(u.IDUSUARIO)}">${esc(u.IDUSUARIO)}</div>
            <div class="card-meta">${nApps} aplicaç${nApps === 1 ? 'ão' : 'ões'} · ${u.total} liberaç${u.total === 1 ? 'ão' : 'ões'}</div>
          </div>
          <span class="card-badge">${nApps}</span>
        </div>
        <div class="card-apps">${appsHtml}</div>
      </div>`;
  }).join('');
}

// Search — busca no servidor
let searchTimer;
document.getElementById('searchInput').addEventListener('input', function () {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => load(this.value.trim()), 350);
});

// Init
load();
</script>
</body>
</html>
