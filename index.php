<?php session_start(); if (!isset($_SESSION['logged_in'])) { header('Location: login.php'); exit; } ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Section Access — Monitoramento</title>
<link rel="icon" type="image/png" href="images/logoBF.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ── Reset & Base ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --bg:       #0f1117;
  --surface:  #1a1b26;
  --sidebar:  #111119;
  --sidebar2: #22223a;
  --primary:  #7c6fff;
  --primary2: #6a5fe0;
  --danger:   #f87171;
  --success:  #4ade80;
  --warning:  #fbbf24;
  --info:     #60a5fa;
  --text:     #e2e8f0;
  --text2:    #8892a4;
  --border:   #2a2b3d;
  --radius:   12px;
  --shadow:   0 1px 4px rgba(0,0,0,.4), 0 4px 20px rgba(0,0,0,.3);
}
body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); display: flex; height: 100vh; overflow: hidden; }

/* ── Sidebar ── */
.sidebar {
  width: 64px; background: var(--sidebar); display: flex; flex-direction: column;
  align-items: center; padding: 20px 0; gap: 8px; z-index: 100;
}
.sidebar .logo { width: 36px; height: 36px; background: var(--primary); border-radius: 10px;
  display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
.sidebar .logo svg { color: #fff; }
.nav-item {
  width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center;
  justify-content: center; cursor: pointer; color: #888; transition: .15s;
  position: relative; text-decoration: none;
}
.nav-item:hover, .nav-item.active { background: var(--sidebar2); color: #fff; }
.nav-item.active::before {
  content: ''; position: absolute; left: -12px; top: 50%; transform: translateY(-50%);
  width: 4px; height: 20px; background: var(--primary); border-radius: 0 4px 4px 0;
}
.nav-sep { flex: 1; }
.nav-item.logout:hover { background: rgba(248,113,113,.15) !important; color: var(--danger) !important; }

/* ── Scrollbars ── */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: var(--bg); }
::-webkit-scrollbar-thumb { background: var(--info); border-radius: 99px; }
::-webkit-scrollbar-thumb:hover { background: #3b8ef7; }
* { scrollbar-width: thin; scrollbar-color: var(--info) var(--bg); }

/* ── Main ── */
.main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

/* ── Topbar ── */
.topbar {
  background: var(--surface); border-bottom: 1px solid var(--border);
  padding: 10px 28px; display: flex; align-items: center; gap: 16px;
}
.topbar-logo { height: 30px; width: auto; object-fit: contain; display: block; }
.topbar-center { position: absolute; left: 50%; transform: translateX(-50%); font-size: 16px; font-weight: 700; color: var(--text); pointer-events: none; }
.topbar { position: relative; }
.topbar .avatar {
  width: 36px; height: 36px; border-radius: 50%; background: var(--primary);
  color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px;
}
.icon-btn {
  width: 36px; height: 36px; border-radius: 8px; border: 1px solid var(--border);
  background: var(--surface); cursor: pointer; display: flex; align-items: center;
  justify-content: center; color: var(--text2); transition: .15s;
}
.icon-btn:hover { background: var(--bg); }

/* ── Content scroll ── */
.content { flex: 1; overflow: hidden; padding: 24px 28px; display: flex; flex-direction: column; gap: 20px; min-height: 0; }

/* ── Stat cards ── */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
.stat-card {
  background: var(--surface); border-radius: var(--radius); padding: 18px 20px;
  box-shadow: var(--shadow); display: flex; align-items: flex-start; gap: 14px;
}
.stat-icon {
  width: 44px; height: 44px; border-radius: 12px; display: flex;
  align-items: center; justify-content: center; flex-shrink: 0;
}
.stat-icon.purple { background: #2d2260; color: var(--primary); }
.stat-icon.blue   { background: #1a2d4a; color: var(--info); }
.stat-icon.green  { background: #14301e; color: var(--success); }
.stat-icon.amber  { background: #2e2310; color: var(--warning); }
.stat-body { flex: 1; }
.stat-value { font-size: 24px; font-weight: 700; line-height: 1; }
.stat-label { font-size: 12px; color: var(--text2); margin-top: 4px; }
.stat-badge {
  font-size: 11px; font-weight: 600; padding: 2px 6px; border-radius: 99px;
  margin-top: 8px; display: inline-block;
}
.stat-badge.up   { background: #14301e; color: #4ade80; }
.stat-badge.down { background: #2e1616; color: #f87171; }

/* ── Table card ── */
.table-card { background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; flex: 1; display: flex; flex-direction: column; min-height: 0; }
.table-header { padding: 18px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--border); flex-wrap: wrap; flex-shrink: 0; }
.table-header h2 { font-size: 16px; font-weight: 700; flex: 1; }
.table-header .sub { font-size: 12px; color: var(--text2); margin-top: 2px; }

/* ── Tabs ── */
.tabs { display: flex; gap: 4px; }
.tab {
  padding: 6px 14px; border-radius: 8px; font-size: 13px; font-weight: 500;
  cursor: pointer; border: none; background: none; color: var(--text2); transition: .15s;
}
.tab.active { background: var(--bg); color: var(--text); }
.tab:hover { background: var(--bg); }

/* ── Search & filters bar ── */
.toolbar { padding: 12px 20px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--border); flex-wrap: wrap; flex-shrink: 0; }
.search-wrap { position: relative; flex: 1; min-width: 200px; }
.search-wrap svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text2); pointer-events: none; }
.search-wrap input {
  width: 100%; padding: 8px 12px 8px 34px; border: 1px solid var(--border);
  border-radius: 8px; font-size: 13px; font-family: inherit; outline: none;
  transition: border-color .15s; background: var(--surface); color: var(--text);
}
.search-wrap input:focus { border-color: var(--primary); }

.filter-select {
  padding: 8px 12px; border: 1px solid var(--border); border-radius: 8px;
  font-size: 13px; font-family: inherit; outline: none; background: var(--surface);
  color: var(--text); cursor: pointer; min-width: 130px;
}

/* ── Buttons ── */
.btn {
  padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600;
  cursor: pointer; border: none; display: inline-flex; align-items: center; gap: 6px;
  transition: .15s; font-family: inherit;
}
.btn-primary { background: var(--primary); color: #fff; }
.btn-primary:hover { background: var(--primary2); }
.btn-outline { background: var(--surface); color: var(--text); border: 1px solid var(--border); }
.btn-outline:hover { background: var(--bg); }
.btn-danger  { background: var(--danger); color: #fff; }
.btn-danger:hover { opacity: .85; }
.btn-sm { padding: 5px 10px; font-size: 12px; }
.btn:disabled { opacity: .5; cursor: not-allowed; }

/* ── Table ── */
.tbl-wrap { flex: 1; overflow: auto; min-height: 0; }
table { width: 100%; border-collapse: collapse; font-size: 13px; }
thead th {
  padding: 10px 16px; text-align: left; font-size: 11px; font-weight: 600;
  color: var(--text2); text-transform: uppercase; letter-spacing: .05em;
  background: var(--bg); border-bottom: 1px solid var(--border); white-space: nowrap;
}
thead th.chk { width: 40px; }
tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; }
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: #1e2030; }
tbody td { padding: 12px 16px; vertical-align: middle; }
tbody tr.selected { background: #252040; }

.user-cell { display: flex; align-items: center; gap: 10px; }
.avatar-sm {
  width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center;
  justify-content: center; font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0;
}
.user-name { font-weight: 600; }
.user-app  { font-size: 11px; color: var(--text2); }

.tag {
  display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: 11px;
  font-weight: 600; white-space: nowrap;
}
.tag-purple { background: #2d2260; color: #a78bfa; }
.tag-blue   { background: #1a2d4a; color: #60a5fa; }
.tag-green  { background: #14301e; color: #4ade80; }
.tag-amber  { background: #2e2310; color: #fbbf24; }
.tag-red    { background: #2e1616; color: #f87171; }
.tag-gray   { background: #1e2030; color: #94a3b8; }

.truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block; }
.col-dados { width: 120px; max-width: 120px; }

.row-actions { display: flex; gap: 4px; }
.action-btn {
  width: 30px; height: 30px; border-radius: 6px; border: 1px solid var(--border);
  background: var(--surface); cursor: pointer; display: flex; align-items: center;
  justify-content: center; color: var(--text2); transition: .15s;
}
.action-btn:hover.view  { border-color: var(--success); color: var(--success); background: #14301e; }
.action-btn:hover.edit  { border-color: var(--primary); color: var(--primary); background: #252040; }
.action-btn:hover.dup   { border-color: var(--info);    color: var(--info);    background: #1a2d4a; }
.action-btn:hover.del   { border-color: var(--danger);  color: var(--danger);  background: #2e1616; }

/* ── Pagination ── */
.pagination { padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; border-top: 1px solid var(--border); flex-shrink: 0; background: var(--surface); }
.pagination .info { font-size: 13px; color: var(--text2); }
.page-btns { display: flex; gap: 6px; }
.page-btn {
  padding: 6px 14px; border-radius: 8px; border: 1px solid var(--border);
  background: var(--surface); font-size: 13px; font-weight: 500; cursor: pointer;
  font-family: inherit; transition: .15s;
}
.page-btn:hover:not(:disabled) { background: var(--bg); }
.page-btn:disabled { opacity: .4; cursor: not-allowed; }
.page-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }

/* ── Modal ── */
.modal-overlay {
  position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(4px);
  z-index: 1000; display: flex; align-items: center; justify-content: center;
  opacity: 0; pointer-events: none; transition: opacity .2s;
}
.modal-overlay.open { opacity: 1; pointer-events: all; }
.modal {
  background: var(--surface); border-radius: 16px; width: 540px; max-width: calc(100vw - 40px);
  max-height: calc(100vh - 40px); overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,.2);
  transform: translateY(12px); transition: transform .2s;
}
.modal-overlay.open .modal { transform: translateY(0); }
.modal-head {
  padding: 20px 24px; border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between;
}
.modal-head h3 { font-size: 16px; font-weight: 700; }
.modal-close {
  width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--border);
  background: none; cursor: pointer; display: flex; align-items: center;
  justify-content: center; color: var(--text2); font-size: 16px;
}
.modal-close:hover { background: var(--bg); }
.modal-body { padding: 24px; display: flex; flex-direction: column; gap: 16px; }
.modal-foot { padding: 16px 24px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 10px; }

/* ── Form ── */
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group.full { grid-column: 1 / -1; }
label { font-size: 12px; font-weight: 600; color: var(--text2); text-transform: uppercase; letter-spacing: .05em; }
.form-control {
  padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px;
  font-size: 13px; font-family: inherit; outline: none; transition: border-color .15s;
  color: var(--text); background: var(--surface);
}
.form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(108,99,255,.12); }
textarea.form-control { resize: vertical; min-height: 80px; }

/* ── View modal fields ── */
.view-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.view-field { display: flex; flex-direction: column; gap: 4px; }
.view-field.full { grid-column: 1 / -1; }
.view-label { font-size: 11px; font-weight: 600; color: var(--text2); text-transform: uppercase; letter-spacing: .05em; }
.view-value {
  font-size: 13px; color: var(--text); background: var(--bg);
  border: 1px solid var(--border); border-radius: 8px; padding: 8px 12px;
  word-break: break-word; min-height: 36px; white-space: pre-wrap;
}
.view-value.empty { color: var(--text2); font-style: italic; }

/* ── Confirm modal ── */
.confirm-modal { max-width: 400px; }
.confirm-body { padding: 24px; text-align: center; }
.confirm-icon {
  width: 56px; height: 56px; border-radius: 50%; background: #2e1616;
  display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;
}
.confirm-body h4 { font-size: 17px; font-weight: 700; margin-bottom: 8px; }
.confirm-body p  { font-size: 13px; color: var(--text2); }

/* ── Toast ── */
.toast-container { position: fixed; bottom: 24px; right: 24px; display: flex; flex-direction: column; gap: 8px; z-index: 9999; }
.toast {
  background: #252636; color: var(--text); padding: 12px 18px; border-radius: 10px;
  font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px;
  box-shadow: 0 4px 20px rgba(0,0,0,.4); transform: translateX(120%); transition: transform .25s;
  max-width: 320px;
}
.toast.show { transform: translateX(0); }
.toast.success { background: var(--success); }
.toast.error   { background: var(--danger); }

/* ── Empty state ── */
.empty-state { padding: 60px 20px; text-align: center; color: var(--text2); }
.empty-state svg { opacity: .3; margin-bottom: 12px; }
.empty-state p { font-size: 14px; }

/* ── Bulk bar ── */
.bulk-bar {
  position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(80px);
  background: #252636; color: var(--text); border-radius: 12px; padding: 12px 20px;
  display: flex; align-items: center; gap: 16px; box-shadow: 0 8px 30px rgba(0,0,0,.5);
  transition: transform .25s; z-index: 500; font-size: 13px; font-weight: 500;
}
.bulk-bar.show { transform: translateX(-50%) translateY(0); }
.bulk-bar .btn-danger { padding: 6px 14px; }

/* ── Loading skeleton ── */
.skeleton { background: linear-gradient(90deg,#252535 25%,#1e1e2e 50%,#252535 75%); background-size: 200% 100%; animation: shimmer 1.2s infinite; border-radius: 6px; }
@keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
</style>
</head>
<body>

<!-- ── Sidebar ── -->
<aside class="sidebar">
  <div class="logo">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
  </div>
  <a class="nav-item active" href="index.php" title="Section Access">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
  </a>
  <a class="nav-item" href="perfis.php" title="Perfil">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
  </a>
  <a class="nav-item" href="aplicacoes.php" title="Aplicações">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
  </a>
  <a class="nav-item" href="relatorio.php" title="Relatórios">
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

<!-- ── Main ── -->
<div class="main">

  <!-- Topbar -->
  <header class="topbar">
    <img src="images/logo.png" alt="Logo" class="topbar-logo">
    <span class="topbar-center">Section Access</span>
  </header>

  <!-- Scrollable content -->
  <div class="content">

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon purple">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
        </div>
        <div class="stat-body">
          <div class="stat-value" id="statTotal">—</div>
          <div class="stat-label">Total de Restrições</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-body">
          <div class="stat-value" id="statUsuarios">—</div>
          <div class="stat-label">Usuários Únicos</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
        </div>
        <div class="stat-body">
          <div class="stat-value" id="statAplicacoes">—</div>
          <div class="stat-label">Aplicações</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon amber">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0 1 12 0v2"/></svg>
        </div>
        <div class="stat-body">
          <div class="stat-value" id="statPerfis">—</div>
          <div class="stat-label">Perfis Distintos</div>
        </div>
      </div>
    </div>

    <!-- Table card -->
    <div class="table-card">

      <!-- Header -->
      <div class="table-header">
        <div>
          <h2>Restrições de Acesso</h2>
          <div class="sub" id="tableSubtitle">Gerencie as restrições por usuário, aplicação e perfil</div>
        </div>
        <div class="tabs">
          <button class="tab active" data-tab="">Todos</button>
          <button class="tab" data-tab="tipo">Por Tipo</button>
        </div>
        <button class="btn btn-outline" id="btnImport" onclick="openImportModal()">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          Importar
        </button>
        <button class="btn btn-primary" onclick="openModal()">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Adicionar
        </button>
      </div>

      <!-- Toolbar -->
      <div class="toolbar">
        <div class="search-wrap">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="searchInput" placeholder="Buscar usuário, aplicação, aba, dados…">
        </div>
        <select class="filter-select" id="filterTipo">
          <option value="">Todos os Tipos</option>
        </select>
        <select class="filter-select" id="filterApp">
          <option value="">Todas as Aplicações</option>
        </select>
        <select class="filter-select" id="filterLimit">
          <option value="10">10 por página</option>
          <option value="25">25 por página</option>
          <option value="50">50 por página</option>
          <option value="100">100 por página</option>
        </select>
      </div>

      <!-- Table -->
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th class="chk"><input type="checkbox" id="checkAll" onclick="toggleAll(this)"></th>
              <th>Usuário / Aplicação</th>
              <th>Aba</th>
              <th class="col-dados">Dados</th>
              <th>Tipo</th>
              <th>Perfil</th>
              <th style="width:140px">Ações</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <tr><td colspan="7"><div class="empty-state"><p>Carregando…</p></div></td></tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="pagination">
        <span class="info" id="paginationInfo">—</span>
        <div class="page-btns" id="pageButtons"></div>
      </div>
    </div>
  </div><!-- /content -->
</div><!-- /main -->

<!-- ── Bulk action bar ── -->
<div class="bulk-bar" id="bulkBar">
  <span id="bulkCount">0 selecionados</span>
  <button class="btn btn-danger btn-sm" onclick="bulkDelete()">
    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
    Excluir selecionados
  </button>
  <button class="btn btn-outline btn-sm" style="color:#fff;border-color:#fff3" onclick="clearSelection()">Cancelar</button>
</div>

<!-- ── Add / Edit Modal ── -->
<div class="modal-overlay" id="formModal">
  <div class="modal">
    <div class="modal-head">
      <h3 id="modalTitle">Adicionar Restrição</h3>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="form-group">
          <label for="fUsuario">ID Usuário</label>
          <input class="form-control" type="text" id="fUsuario" placeholder="ex: joao.silva" maxlength="50" list="dlUsuario" autocomplete="off">
          <datalist id="dlUsuario"></datalist>
        </div>
        <div class="form-group">
          <label>Aplicação</label>
          <select class="form-control" id="fAplicacaoSel" onchange="onAppChange()">
            <option value="">— Selecione —</option>
            <option value="__outro__">✏ Outra (nova)…</option>
          </select>
          <input class="form-control" type="text" id="fAplicacao" placeholder="Nome da nova aplicação…" maxlength="50" style="display:none;margin-top:6px">
        </div>
        <div class="form-group">
          <label for="fAba">Aba</label>
          <input class="form-control" type="text" id="fAba" placeholder="ex: Dashboard" maxlength="150" list="dlAba" autocomplete="off" oninput="scheduleReloadOptions()">
          <datalist id="dlAba"></datalist>
        </div>
        <div class="form-group">
          <label for="fTipo">Tipo</label>
          <input class="form-control" type="text" id="fTipo" placeholder="ex: ADMIN" maxlength="50" list="tiposList" autocomplete="off" oninput="scheduleReloadOptions()">
          <datalist id="tiposList"></datalist>
        </div>
        <div class="form-group">
          <label for="fPerfil">ID Perfil</label>
          <input class="form-control" type="number" id="fPerfil" placeholder="ex: 1" min="0" max="99" list="dlPerfil" oninput="scheduleReloadOptions()">
          <datalist id="dlPerfil"></datalist>
        </div>
        <div class="form-group full">
          <label for="fDados">Dados</label>
          <textarea class="form-control" id="fDados" placeholder="Dados de restrição…" maxlength="500"></textarea>
        </div>
      </div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-outline" onclick="closeModal()">Cancelar</button>
      <button class="btn btn-primary" id="btnSave" onclick="saveRecord()">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
        Salvar
      </button>
    </div>
  </div>
</div>

<!-- ── View Modal ── -->
<div class="modal-overlay" id="viewModal">
  <div class="modal">
    <div class="modal-head">
      <h3>Detalhes da Liberação</h3>
      <button class="modal-close" onclick="closeViewModal()">✕</button>
    </div>
    <div class="modal-body" id="viewModalBody" style="gap:12px;">
    </div>
    <div class="modal-foot">
      <button class="btn btn-outline" onclick="closeViewModal()">Fechar</button>
      <button class="btn btn-primary" id="viewBtnEdit">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Editar
      </button>
    </div>
  </div>
</div>

<!-- ── Confirm Delete Modal ── -->
<div class="modal-overlay" id="confirmModal">
  <div class="modal confirm-modal">
    <div class="confirm-body">
      <div class="confirm-icon">
        <svg width="24" height="24" fill="none" stroke="#ef4444" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
      </div>
      <h4>Confirmar exclusão</h4>
      <p id="confirmMsg">Tem certeza que deseja excluir este registro?</p>
    </div>
    <div class="modal-foot" style="justify-content:center; gap:12px;">
      <button class="btn btn-outline" onclick="closeConfirm()">Cancelar</button>
      <button class="btn btn-danger" id="btnConfirmDel" onclick="confirmDelete()">
        Sim, excluir
      </button>
    </div>
  </div>
</div>

<!-- ── Import Modal ── -->
<div class="modal-overlay" id="importModal">
  <div class="modal">
    <div class="modal-head">
      <h3>Importar via CSV</h3>
      <button class="modal-close" onclick="closeImportModal()">✕</button>
    </div>
    <div class="modal-body">
      <p style="font-size:13px;color:var(--text2);margin-bottom:8px;">
        Cole o conteúdo CSV abaixo. Formato esperado (sem cabeçalho):<br>
        <code style="font-size:11px;background:var(--bg);padding:4px 8px;border-radius:4px;display:inline-block;margin-top:4px;">
          IDUSUARIO;APLICACAO;ABA;DADOS;TIPO;idPerfil
        </code>
      </p>
      <textarea class="form-control" id="csvInput" rows="10" placeholder="joao.silva;BI_Vendas;Dashboard;REGIAO=SP;ADMIN;1&#10;maria.souza;BI_RH;Folha;DEPT=TI;USER;2"></textarea>
      <div id="importPreview" style="font-size:12px;color:var(--text2);margin-top:4px;"></div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-outline" onclick="closeImportModal()">Cancelar</button>
      <button class="btn btn-primary" onclick="importCSV()">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
        Importar
      </button>
    </div>
  </div>
</div>

<!-- ── Toast container ── -->
<div class="toast-container" id="toastContainer"></div>

<script>
// ── State ─────────────────────────────────────────────────────────────────────
const state = {
  page: 1, limit: 10, total: 0, totalPages: 0,
  search: '', tipo: '', app: '',
  selected: new Set(),
  editId: null,
  deleteId: null,
};

// ── Color palette for avatars ─────────────────────────────────────────────────
const COLORS = ['#6c63ff','#3b82f6','#22c55e','#f59e0b','#ef4444','#8b5cf6','#14b8a6','#f97316'];
function colorFor(str) {
  let h = 0; for (const c of String(str)) h = (h * 31 + c.charCodeAt(0)) % COLORS.length;
  return COLORS[h];
}
function initials(str) {
  return String(str).split(/[\s._-]/).map(p=>p[0]||'').join('').toUpperCase().slice(0,2) || '?';
}

// ── Tag style ─────────────────────────────────────────────────────────────────
const TAG_CLASSES = ['tag-purple','tag-blue','tag-green','tag-amber','tag-red','tag-gray'];
const tagMap = {};
let tagIdx = 0;
function tagClass(val) {
  if (!val) return 'tag-gray';
  if (!tagMap[val]) tagMap[val] = TAG_CLASSES[tagIdx++ % TAG_CLASSES.length];
  return tagMap[val];
}

// ── API ───────────────────────────────────────────────────────────────────────
async function api(params, body = null, method = 'GET') {
  const url = 'api.php?' + new URLSearchParams(params);
  const opts = { method, headers: {'Content-Type':'application/json'} };
  if (body) { opts.method = 'POST'; opts.body = JSON.stringify(body); }
  const r = await fetch(url, opts);
  return r.json();
}

// ── Load table ────────────────────────────────────────────────────────────────
async function loadTable() {
  const tbody = document.getElementById('tableBody');
  tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><p>Carregando…</p></div></td></tr>`;

  const data = await api({
    action: 'list', page: state.page, limit: state.limit,
    search: state.search, tipo: state.tipo, app: state.app,
  });

  state.total      = data.total;
  state.totalPages = data.totalPages;

  document.getElementById('tableSubtitle').textContent =
    `${data.total} registro(s) encontrado(s)`;

  if (!data.data.length) {
    tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state">
      <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <p>Nenhum registro encontrado</p></div></td></tr>`;
    renderPagination(data);
    return;
  }

  tbody.innerHTML = data.data.map(r => `
    <tr class="${state.selected.has(r.id)?'selected':''}" data-id="${r.id}">
      <td><input type="checkbox" class="row-check" data-id="${r.id}" ${state.selected.has(r.id)?'checked':''}
          onchange="toggleRow(this)"></td>
      <td>
        <div class="user-cell">
          <div class="avatar-sm" style="background:${colorFor(r.IDUSUARIO)}">${initials(r.IDUSUARIO)}</div>
          <div>
            <div class="user-name">${esc(r.IDUSUARIO)}</div>
            <div class="user-app">${esc(r.APLICACAO)}</div>
          </div>
        </div>
      </td>
      <td><span class="truncate" title="${esc(r.ABA)}">${esc(r.ABA)}</span></td>
      <td class="col-dados"><span class="truncate" title="${esc(r.DADOS)}">${esc(r.DADOS)}</span></td>
      <td><span class="tag ${tagClass(r.TIPO)}">${esc(r.TIPO)}</span></td>
      <td>${r.idPerfil !== null ? `<span class="tag tag-gray">${esc(r.idPerfil)}</span>` : '<span style="color:var(--text2)">—</span>'}</td>
      <td>
        <div class="row-actions">
          <button class="action-btn view" title="Visualizar" onclick="viewRecord(${r.id})">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
          <button class="action-btn edit" title="Editar" onclick="editRecord(${r.id})">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          </button>
          <button class="action-btn dup" title="Duplicar e Editar" onclick="duplicateRecord(${r.id})">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          </button>
          <button class="action-btn del" title="Excluir" onclick="deleteRecord(${r.id})">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
          </button>
        </div>
      </td>
    </tr>`).join('');

  renderPagination(data);
  updateCheckAll();
}

function esc(v) { return String(v ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

// ── Pagination ────────────────────────────────────────────────────────────────
function renderPagination(data) {
  const from = data.total === 0 ? 0 : (data.page - 1) * data.limit + 1;
  const to   = Math.min(data.page * data.limit, data.total);
  document.getElementById('paginationInfo').textContent = `Mostrando ${from}–${to} de ${data.total}`;

  const wrap = document.getElementById('pageButtons');
  const pages = data.totalPages;
  const cur   = data.page;

  let btns = '';
  btns += `<button class="page-btn" onclick="goPage(${cur-1})" ${cur<=1?'disabled':''}>← Anterior</button>`;

  const range = pageRange(cur, pages);
  for (const p of range) {
    if (p === '…') {
      btns += `<button class="page-btn" disabled>…</button>`;
    } else {
      btns += `<button class="page-btn ${p===cur?'active':''}" onclick="goPage(${p})">${p}</button>`;
    }
  }

  btns += `<button class="page-btn" onclick="goPage(${cur+1})" ${cur>=pages?'disabled':''}>Próximo →</button>`;
  wrap.innerHTML = btns;
}

function pageRange(cur, total) {
  if (total <= 7) return Array.from({length:total},(_,i)=>i+1);
  const r = [1];
  if (cur > 3) r.push('…');
  for (let p = Math.max(2,cur-1); p <= Math.min(total-1,cur+1); p++) r.push(p);
  if (cur < total-2) r.push('…');
  r.push(total);
  return r;
}

function goPage(p) {
  if (p < 1 || p > state.totalPages) return;
  state.page = p;
  loadTable();
}

// ── Stats ─────────────────────────────────────────────────────────────────────
async function loadStats() {
  const s = await api({action:'stats'});
  document.getElementById('statTotal').textContent     = s.total.toLocaleString('pt-BR');
  document.getElementById('statUsuarios').textContent   = s.usuarios.toLocaleString('pt-BR');
  document.getElementById('statAplicacoes').textContent = s.aplicacoes.toLocaleString('pt-BR');
  document.getElementById('statPerfis').textContent     = s.perfis.toLocaleString('pt-BR');
}

// ── Filters ───────────────────────────────────────────────────────────────────
async function loadFilters() {
  const f = await api({action:'filters'});

  const selTipo = document.getElementById('filterTipo');
  f.tipos.forEach(t => {
    const o = document.createElement('option'); o.value = t.TIPO; o.textContent = t.TIPO; selTipo.appendChild(o);
  });

  const selApp = document.getElementById('filterApp');
  f.apps.forEach(a => {
    const o = document.createElement('option'); o.value = a.APLICACAO; o.textContent = a.APLICACAO; selApp.appendChild(o);
  });
}

// ── Form Options (modal, cascade) ─────────────────────────────────────────────
function getFormFilters() {
  const selApp = document.getElementById('fAplicacaoSel');
  // Apenas a APLICAÇÃO filtra os demais campos — ABA/TIPO/PERFIL não filtram o select de apps
  return {
    app: selApp.value === '__outro__' ? '' : selApp.value,
  };
}

let optionsTimer;
function scheduleReloadOptions() {
  clearTimeout(optionsTimer);
  optionsTimer = setTimeout(loadFormOptions, 300);
}

async function loadFormOptions() {
  const opts = await api({action: 'form_options', ...getFormFilters()});

  fillDatalist('dlUsuario', opts.usuarios || []);
  fillDatalist('dlAba',     opts.abas     || []);
  fillDatalist('tiposList', opts.tipos    || []);
  fillDatalist('dlPerfil',  opts.perfis   || []);
  fillAppSelect(opts.apps || []);
}

function fillDatalist(id, values) {
  const dl = document.getElementById(id);
  if (!dl) return;
  dl.innerHTML = '';
  values.forEach(v => { const o = document.createElement('option'); o.value = v; dl.appendChild(o); });
}

function fillAppSelect(apps) {
  const sel = document.getElementById('fAplicacaoSel');
  const cur = sel.value;
  sel.innerHTML = '';

  const empty = document.createElement('option');
  empty.value = ''; empty.textContent = '— Selecione —';
  sel.appendChild(empty);

  apps.forEach(app => {
    const o = document.createElement('option'); o.value = app; o.textContent = app;
    sel.appendChild(o);
  });

  const outro = document.createElement('option');
  outro.value = '__outro__'; outro.textContent = '✏ Outra (nova)…';
  sel.appendChild(outro);

  // restore previous selection if still valid
  if (cur && [...sel.options].some(o => o.value === cur)) sel.value = cur;
}

function onAppChange() {
  const sel = document.getElementById('fAplicacaoSel');
  const inp = document.getElementById('fAplicacao');
  if (sel.value === '__outro__') {
    inp.style.display = '';
    inp.value = '';
    inp.focus();
  } else {
    inp.style.display = 'none';
    inp.value = '';
  }
  loadFormOptions();
}

function setAplicacao(val) {
  const sel = document.getElementById('fAplicacaoSel');
  const inp = document.getElementById('fAplicacao');
  if (!val) { sel.value = ''; inp.style.display = 'none'; inp.value = ''; return; }
  const exists = [...sel.options].some(o => o.value === val && o.value !== '' && o.value !== '__outro__');
  if (exists) {
    sel.value = val; inp.style.display = 'none'; inp.value = '';
  } else {
    sel.value = '__outro__'; inp.style.display = ''; inp.value = val;
  }
}

// ── Selection ─────────────────────────────────────────────────────────────────
function toggleRow(cb) {
  const id = parseInt(cb.dataset.id);
  if (cb.checked) state.selected.add(id); else state.selected.delete(id);
  cb.closest('tr').classList.toggle('selected', cb.checked);
  updateBulkBar();
  updateCheckAll();
}
function toggleAll(master) {
  document.querySelectorAll('.row-check').forEach(cb => {
    cb.checked = master.checked;
    const id = parseInt(cb.dataset.id);
    if (master.checked) state.selected.add(id); else state.selected.delete(id);
    cb.closest('tr').classList.toggle('selected', master.checked);
  });
  updateBulkBar();
}
function clearSelection() {
  state.selected.clear();
  document.querySelectorAll('.row-check').forEach(cb => { cb.checked = false; cb.closest('tr').classList.remove('selected'); });
  document.getElementById('checkAll').checked = false;
  updateBulkBar();
}
function updateBulkBar() {
  const bar = document.getElementById('bulkBar');
  const n   = state.selected.size;
  document.getElementById('bulkCount').textContent = `${n} selecionado${n!==1?'s':''}`;
  bar.classList.toggle('show', n > 0);
}
function updateCheckAll() {
  const all = document.querySelectorAll('.row-check');
  const chk = document.getElementById('checkAll');
  if (!all.length) { chk.checked = false; chk.indeterminate = false; return; }
  const cnt = [...all].filter(c=>c.checked).length;
  chk.checked = cnt === all.length;
  chk.indeterminate = cnt > 0 && cnt < all.length;
}

// ── CRUD ──────────────────────────────────────────────────────────────────────
async function openModal(id = null) {
  state.editId = id;
  document.getElementById('modalTitle').textContent = id ? 'Editar Restrição' : 'Adicionar Restrição';
  clearForm();
  await loadFormOptions();
  if (id) {
    const r = await api({action:'get', id});
    document.getElementById('fUsuario').value = r.IDUSUARIO ?? '';
    document.getElementById('fAba').value     = r.ABA       ?? '';
    document.getElementById('fDados').value   = r.DADOS     ?? '';
    document.getElementById('fTipo').value    = r.TIPO      ?? '';
    document.getElementById('fPerfil').value  = r.idPerfil  ?? '';
    setAplicacao(r.APLICACAO ?? '');
  }
  document.getElementById('formModal').classList.add('open');
}
function closeModal() { document.getElementById('formModal').classList.remove('open'); }
function clearForm() {
  ['fUsuario','fAba','fDados','fTipo','fPerfil'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('fAplicacaoSel').value = '';
  document.getElementById('fAplicacao').value    = '';
  document.getElementById('fAplicacao').style.display = 'none';
}

async function saveRecord() {
  const selApp = document.getElementById('fAplicacaoSel');
  const aplicacao = selApp.value === '__outro__'
    ? document.getElementById('fAplicacao').value.trim()
    : selApp.value;

  const body = {
    IDUSUARIO: document.getElementById('fUsuario').value.trim(),
    APLICACAO:  aplicacao,
    ABA:        document.getElementById('fAba').value.trim(),
    DADOS:      document.getElementById('fDados').value.trim(),
    TIPO:       document.getElementById('fTipo').value.trim(),
    idPerfil:   document.getElementById('fPerfil').value,
  };

  const btn = document.getElementById('btnSave');
  btn.disabled = true;

  const res = state.editId
    ? await api({action:'update', id:state.editId}, body)
    : await api({action:'create'}, body);

  btn.disabled = false;

  if (res.error) { toast(res.error, 'error'); return; }

  toast(state.editId ? 'Registro atualizado!' : 'Registro criado!', 'success');
  closeModal();
  loadTable();
  loadStats();
}

function editRecord(id) { openModal(id); }

async function viewRecord(id) {
  const r = await api({action:'get', id});
  if (r.error) { toast(r.error, 'error'); return; }

  const fields = [
    { label: 'ID',         value: r.id,        full: false },
    { label: 'ID Usuário', value: r.IDUSUARIO,  full: false },
    { label: 'Aplicação',  value: r.APLICACAO,  full: false },
    { label: 'Aba',        value: r.ABA,        full: false },
    { label: 'Tipo',       value: r.TIPO,       full: false },
    { label: 'ID Perfil',  value: r.idPerfil,   full: false },
    { label: 'Dados',      value: r.DADOS,      full: true  },
  ];

  document.getElementById('viewModalBody').innerHTML = `
    <div class="view-grid">
      ${fields.map(f => {
        const val = f.value !== null && f.value !== undefined && String(f.value) !== ''
          ? esc(String(f.value)) : null;
        return `<div class="view-field${f.full ? ' full' : ''}">
          <span class="view-label">${f.label}</span>
          <div class="view-value${val ? '' : ' empty'}">${val ?? '—'}</div>
        </div>`;
      }).join('')}
    </div>`;

  document.getElementById('viewBtnEdit').onclick = () => { closeViewModal(); openModal(id); };
  document.getElementById('viewModal').classList.add('open');
}
function closeViewModal() { document.getElementById('viewModal').classList.remove('open'); }

async function duplicateRecord(id) {
  const res = await api({action: 'duplicate', id});
  if (res.error) { toast(res.error, 'error'); return; }
  toast('Registro duplicado! Abrindo para edição…', 'success');
  loadTable();
  loadStats();
  openModal(res.id);
}

function deleteRecord(id) {
  state.deleteId = id;
  document.getElementById('confirmMsg').textContent = `Tem certeza que deseja excluir o registro #${id}?`;
  document.getElementById('confirmModal').classList.add('open');
}
function closeConfirm() { document.getElementById('confirmModal').classList.remove('open'); }

async function confirmDelete() {
  const btn = document.getElementById('btnConfirmDel');
  btn.disabled = true;
  const res = await api({action:'delete', id:state.deleteId});
  btn.disabled = false;
  closeConfirm();
  if (res.error) { toast(res.error, 'error'); return; }
  state.selected.delete(state.deleteId);
  toast('Registro excluído.', 'success');
  if (state.page > 1 && state.total - 1 <= (state.page - 1) * state.limit) state.page--;
  loadTable();
  loadStats();
  updateBulkBar();
}

async function bulkDelete() {
  const ids = [...state.selected];
  if (!ids.length) return;
  document.getElementById('confirmMsg').textContent = `Excluir ${ids.length} registro(s) selecionado(s)?`;
  state.deleteId = '__bulk__';
  document.getElementById('btnConfirmDel').onclick = async () => {
    const btn = document.getElementById('btnConfirmDel');
    btn.disabled = true;
    const res = await api({action:'delete_bulk'}, {ids});
    btn.disabled = false;
    closeConfirm();
    if (res.error) { toast(res.error,'error'); return; }
    toast(`${res.deleted} registro(s) excluído(s).`,'success');
    state.selected.clear();
    updateBulkBar();
    if (state.page > 1) state.page = 1;
    loadTable();
    loadStats();
    document.getElementById('btnConfirmDel').onclick = confirmDelete;
  };
  document.getElementById('confirmModal').classList.add('open');
}

// ── Import CSV ────────────────────────────────────────────────────────────────
function openImportModal()  { document.getElementById('importModal').classList.add('open'); }
function closeImportModal() { document.getElementById('importModal').classList.remove('open'); document.getElementById('csvInput').value=''; document.getElementById('importPreview').textContent=''; }

document.getElementById('csvInput').addEventListener('input', function() {
  const lines = this.value.trim().split('\n').filter(Boolean);
  document.getElementById('importPreview').textContent = lines.length ? `${lines.length} linha(s) detectada(s)` : '';
});

async function importCSV() {
  const raw = document.getElementById('csvInput').value.trim();
  if (!raw) { toast('Cole o conteúdo CSV primeiro.','error'); return; }

  const lines = raw.split('\n').filter(Boolean);
  const records = [];

  for (const line of lines) {
    const parts = line.split(';');
    if (parts.length < 5) continue;
    records.push({
      IDUSUARIO: parts[0]?.trim() ?? '',
      APLICACAO:  parts[1]?.trim() ?? '',
      ABA:        parts[2]?.trim() ?? '',
      DADOS:      parts[3]?.trim() ?? '',
      TIPO:       parts[4]?.trim() ?? '',
      idPerfil:   parts[5]?.trim() ?? '',
    });
  }

  if (!records.length) { toast('Nenhuma linha válida encontrada.','error'); return; }

  let ok = 0, fail = 0;
  for (const rec of records) {
    const res = await api({action:'create'}, rec);
    if (res.success) ok++; else fail++;
  }

  closeImportModal();
  toast(`Importados: ${ok} | Falhas: ${fail}`, ok > 0 ? 'success' : 'error');
  loadTable(); loadStats(); loadFilters();
}

// ── Toast ─────────────────────────────────────────────────────────────────────
function toast(msg, type = 'success') {
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `
    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
      ${type==='success'?'<polyline points="20 6 9 17 4 12"/>':'<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>'}
    </svg>
    ${msg}`;
  document.getElementById('toastContainer').appendChild(t);
  requestAnimationFrame(() => t.classList.add('show'));
  setTimeout(() => { t.classList.remove('show'); setTimeout(()=>t.remove(),300); }, 3500);
}

// ── Events ────────────────────────────────────────────────────────────────────
let searchTimer;
document.getElementById('searchInput').addEventListener('input', function() {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => { state.search = this.value; state.page = 1; loadTable(); }, 350);
});
document.getElementById('filterTipo').addEventListener('change', function() { state.tipo = this.value; state.page = 1; loadTable(); });
document.getElementById('filterApp').addEventListener('change',  function() { state.app  = this.value; state.page = 1; loadTable(); });
document.getElementById('filterLimit').addEventListener('change', function() { state.limit = parseInt(this.value); state.page = 1; loadTable(); });

document.querySelectorAll('.tab').forEach(btn => btn.addEventListener('click', function() {
  document.querySelectorAll('.tab').forEach(b=>b.classList.remove('active'));
  this.classList.add('active');
}));

// Close modals on overlay click
['formModal','confirmModal','importModal','viewModal'].forEach(id => {
  document.getElementById(id).addEventListener('click', function(e) {
    if (e.target === this) {
      if (id === 'formModal') closeModal();
      else if (id === 'confirmModal') closeConfirm();
      else if (id === 'viewModal') closeViewModal();
      else closeImportModal();
    }
  });
});

// Keyboard shortcut: Esc closes modals
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') { closeModal(); closeConfirm(); closeImportModal(); closeViewModal(); }
});

// ── Init ──────────────────────────────────────────────────────────────────────
loadStats();
loadFilters();
loadTable();
</script>
</body>
</html>
