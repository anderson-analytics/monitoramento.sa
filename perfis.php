<?php session_start(); if (!isset($_SESSION['logged_in'])) { header('Location: login.php'); exit; } ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfis — Monitoramento</title>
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

.main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
.topbar {
  background: var(--surface); border-bottom: 1px solid var(--border);
  padding: 10px 28px; display: flex; align-items: center; gap: 16px; position: relative;
}
.topbar-logo { height: 30px; width: auto; object-fit: contain; display: block; }
.topbar-center { position: absolute; left: 50%; transform: translateX(-50%); font-size: 16px; font-weight: 700; color: var(--text); pointer-events: none; }

.content { flex: 1; overflow: hidden; padding: 24px 28px; display: flex; flex-direction: column; gap: 20px; min-height: 0; }

.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
.stat-card { background: var(--surface); border-radius: var(--radius); padding: 18px 20px; box-shadow: var(--shadow); display: flex; align-items: flex-start; gap: 14px; }
.stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.stat-icon.purple { background: #2d2260; color: var(--primary); }
.stat-icon.blue   { background: #1a2d4a; color: var(--info); }
.stat-icon.green  { background: #14301e; color: var(--success); }
.stat-icon.amber  { background: #2e2310; color: var(--warning); }
.stat-body { flex: 1; }
.stat-value { font-size: 24px; font-weight: 700; line-height: 1; }
.stat-label { font-size: 12px; color: var(--text2); margin-top: 4px; }

.table-card { background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; flex: 1; display: flex; flex-direction: column; min-height: 0; }
.table-header { padding: 18px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid var(--border); flex-wrap: wrap; flex-shrink: 0; }
.table-header h2 { font-size: 16px; font-weight: 700; flex: 1; }
.table-header .sub { font-size: 12px; color: var(--text2); margin-top: 2px; }

.toolbar { padding: 12px 20px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--border); flex-wrap: wrap; flex-shrink: 0; }
.search-wrap { position: relative; flex: 1; min-width: 200px; }
.search-wrap svg { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text2); pointer-events: none; }
.search-wrap input { width: 100%; padding: 8px 12px 8px 34px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; font-family: inherit; outline: none; transition: border-color .15s; background: var(--surface); color: var(--text); }
.search-wrap input:focus { border-color: var(--primary); }
.filter-select { padding: 8px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; font-family: inherit; outline: none; background: var(--surface); color: var(--text); cursor: pointer; min-width: 160px; }

.btn { padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; display: inline-flex; align-items: center; gap: 6px; transition: .15s; font-family: inherit; }
.btn-primary { background: var(--primary); color: #fff; }
.btn-primary:hover { background: var(--primary2); }
.btn-outline { background: var(--surface); color: var(--text); border: 1px solid var(--border); }
.btn-outline:hover { background: var(--bg); }
.btn-danger  { background: var(--danger); color: #fff; }
.btn-danger:hover { opacity: .85; }
.btn-sm { padding: 5px 10px; font-size: 12px; }
.btn:disabled { opacity: .5; cursor: not-allowed; }

.tbl-wrap { flex: 1; overflow: auto; min-height: 0; }
table { width: 100%; border-collapse: collapse; font-size: 13px; }
thead th { padding: 10px 16px; text-align: left; font-size: 11px; font-weight: 600; color: var(--text2); text-transform: uppercase; letter-spacing: .05em; background: var(--bg); border-bottom: 1px solid var(--border); white-space: nowrap; }
thead th.chk { width: 40px; }
tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; }
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: #1e2030; }
tbody td { padding: 12px 16px; vertical-align: middle; }
tbody tr.selected { background: #252040; }

.tag { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: 11px; font-weight: 600; white-space: nowrap; }
.tag-purple { background: #2d2260; color: #a78bfa; }
.tag-blue   { background: #1a2d4a; color: #60a5fa; }
.tag-green  { background: #14301e; color: #4ade80; }
.tag-amber  { background: #2e2310; color: #fbbf24; }
.tag-gray   { background: #1e2030; color: #94a3b8; }
.truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block; max-width: 300px; }

.row-actions { display: flex; gap: 4px; }
.action-btn { width: 30px; height: 30px; border-radius: 6px; border: 1px solid var(--border); background: var(--surface); cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--text2); transition: .15s; }
.action-btn:hover.view  { border-color: var(--success); color: var(--success); background: #14301e; }
.action-btn:hover.edit  { border-color: var(--primary); color: var(--primary); background: #252040; }
.action-btn:hover.dup   { border-color: var(--info);    color: var(--info);    background: #1a2d4a; }
.action-btn:hover.del   { border-color: var(--danger);  color: var(--danger);  background: #2e1616; }

.pagination { padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; border-top: 1px solid var(--border); flex-shrink: 0; background: var(--surface); }
.pagination .info { font-size: 13px; color: var(--text2); }
.page-btns { display: flex; gap: 6px; }
.page-btn { padding: 6px 14px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); font-size: 13px; font-weight: 500; cursor: pointer; font-family: inherit; transition: .15s; }
.page-btn:hover:not(:disabled) { background: var(--bg); }
.page-btn:disabled { opacity: .4; cursor: not-allowed; }
.page-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); }

.modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); backdrop-filter: blur(4px); z-index: 1000; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity .2s; }
.modal-overlay.open { opacity: 1; pointer-events: all; }
.modal { background: var(--surface); border-radius: 16px; width: 480px; max-width: calc(100vw - 40px); max-height: calc(100vh - 40px); overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,.2); transform: translateY(12px); transition: transform .2s; }
.modal-overlay.open .modal { transform: translateY(0); }
.modal-head { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
.modal-head h3 { font-size: 16px; font-weight: 700; }
.modal-close { width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--border); background: none; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--text2); font-size: 16px; }
.modal-close:hover { background: var(--bg); }
.modal-body { padding: 24px; display: flex; flex-direction: column; gap: 16px; }
.modal-foot { padding: 16px 24px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 10px; }

.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group.full { grid-column: 1 / -1; }
label { font-size: 12px; font-weight: 600; color: var(--text2); text-transform: uppercase; letter-spacing: .05em; }
.form-control { padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; font-family: inherit; outline: none; transition: border-color .15s; color: var(--text); background: var(--surface); }
.form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(108,99,255,.12); }

.view-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.view-field { display: flex; flex-direction: column; gap: 4px; }
.view-field.full { grid-column: 1 / -1; }
.view-label { font-size: 11px; font-weight: 600; color: var(--text2); text-transform: uppercase; letter-spacing: .05em; }
.view-value { font-size: 13px; color: var(--text); background: var(--bg); border: 1px solid var(--border); border-radius: 8px; padding: 8px 12px; word-break: break-word; min-height: 36px; }
.view-value.empty { color: var(--text2); font-style: italic; }

.confirm-modal { max-width: 400px; }
.confirm-body { padding: 24px; text-align: center; }
.confirm-icon { width: 56px; height: 56px; border-radius: 50%; background: #2e1616; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
.confirm-body h4 { font-size: 17px; font-weight: 700; margin-bottom: 8px; }
.confirm-body p  { font-size: 13px; color: var(--text2); }

.toast-container { position: fixed; bottom: 24px; right: 24px; display: flex; flex-direction: column; gap: 8px; z-index: 9999; }
.toast { background: #252636; color: var(--text); padding: 12px 18px; border-radius: 10px; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 20px rgba(0,0,0,.4); transform: translateX(120%); transition: transform .25s; max-width: 320px; }
.toast.show { transform: translateX(0); }
.toast.success { background: var(--success); }
.toast.error   { background: var(--danger); }

.empty-state { padding: 60px 20px; text-align: center; color: var(--text2); }
.empty-state svg { opacity: .3; margin-bottom: 12px; }
.empty-state p { font-size: 14px; }

.bulk-bar { position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(80px); background: #252636; color: var(--text); border-radius: 12px; padding: 12px 20px; display: flex; align-items: center; gap: 16px; box-shadow: 0 8px 30px rgba(0,0,0,.5); transition: transform .25s; z-index: 500; font-size: 13px; font-weight: 500; }
.bulk-bar.show { transform: translateX(-50%) translateY(0); }
</style>
</head>
<body>

<!-- ── Sidebar ── -->
<aside class="sidebar">
  <div class="logo">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
  </div>
  <a class="nav-item" href="index.php" title="Section Access">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
  </a>
  <a class="nav-item active" href="perfis.php" title="Perfil">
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
  <header class="topbar">
    <img src="images/logo.png" alt="Logo" class="topbar-logo">
    <span class="topbar-center">Perfis</span>
  </header>

  <div class="content">

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon purple">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
        </div>
        <div class="stat-body">
          <div class="stat-value" id="statTotal">—</div>
          <div class="stat-label">Total de Registros</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-body">
          <div class="stat-value" id="statNomes">—</div>
          <div class="stat-label">Nomes Distintos</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="stat-body">
          <div class="stat-value" id="statRestricoes">—</div>
          <div class="stat-label">Restrições Distintas</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon amber">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div class="stat-body">
          <div class="stat-value" id="statSemRestricao">—</div>
          <div class="stat-label">Sem Restrição</div>
        </div>
      </div>
    </div>

    <!-- Table card -->
    <div class="table-card">
      <div class="table-header">
        <div>
          <h2>Perfis de Acesso</h2>
          <div class="sub" id="tableSubtitle">Gerencie os perfis e suas restrições</div>
        </div>
        <button class="btn btn-primary" onclick="openModal()">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Adicionar
        </button>
      </div>

      <div class="toolbar">
        <div class="search-wrap">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="searchInput" placeholder="Buscar nome, restrição…">
        </div>
        <select class="filter-select" id="filterNome">
          <option value="">Todos os Nomes</option>
        </select>
        <select class="filter-select" id="filterRes1">
          <option value="">Todas as Restrições</option>
        </select>
        <select class="filter-select" id="filterLimit">
          <option value="10">10 por página</option>
          <option value="25">25 por página</option>
          <option value="50">50 por página</option>
          <option value="100">100 por página</option>
        </select>
      </div>

      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th class="chk"><input type="checkbox" id="checkAll" onclick="toggleAll(this)"></th>
              <th style="width:60px">ID</th>
              <th>Nome</th>
              <th>Restrição 1</th>
              <th style="width:140px">Ações</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <tr><td colspan="5"><div class="empty-state"><p>Carregando…</p></div></td></tr>
          </tbody>
        </table>
      </div>

      <div class="pagination">
        <span class="info" id="paginationInfo">—</span>
        <div class="page-btns" id="pageButtons"></div>
      </div>
    </div>
  </div>
</div>

<!-- ── Bulk bar ── -->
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
      <h3 id="modalTitle">Adicionar Perfil</h3>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="form-group">
          <label for="fNome">Nome</label>
          <input class="form-control" type="text" id="fNome" placeholder="ex: ADMIN" maxlength="50" list="dlNome" autocomplete="off" oninput="scheduleReloadOptions()">
          <datalist id="dlNome"></datalist>
        </div>
        <div class="form-group">
          <label for="fRes1">Restrição 1</label>
          <input class="form-control" type="text" id="fRes1" placeholder="ex: REGIAO=SP" maxlength="50" list="dlRes1" autocomplete="off" oninput="scheduleReloadOptions()">
          <datalist id="dlRes1"></datalist>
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
      <h3>Detalhes do Perfil</h3>
      <button class="modal-close" onclick="closeViewModal()">✕</button>
    </div>
    <div class="modal-body" id="viewModalBody" style="gap:12px;"></div>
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
      <button class="btn btn-danger" id="btnConfirmDel" onclick="confirmDelete()">Sim, excluir</button>
    </div>
  </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script>
const state = {
  page: 1, limit: 10, total: 0, totalPages: 0,
  search: '', nome: '', res1: '',
  selected: new Set(),
  editId: null, deleteId: null,
};

async function api(params, body = null) {
  const url = 'api_perfis.php?' + new URLSearchParams(params);
  const opts = { method: 'GET', headers: {'Content-Type':'application/json'} };
  if (body) { opts.method = 'POST'; opts.body = JSON.stringify(body); }
  const r = await fetch(url, opts);
  return r.json();
}

function esc(v) {
  return String(v ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Table ─────────────────────────────────────────────────────────────────────
async function loadTable() {
  const tbody = document.getElementById('tableBody');
  tbody.innerHTML = `<tr><td colspan="5"><div class="empty-state"><p>Carregando…</p></div></td></tr>`;

  const data = await api({
    action: 'list', page: state.page, limit: state.limit,
    search: state.search, nome: state.nome, res1: state.res1,
  });

  state.total      = data.total;
  state.totalPages = data.totalPages;
  document.getElementById('tableSubtitle').textContent = `${data.total} registro(s) encontrado(s)`;

  if (!data.data.length) {
    tbody.innerHTML = `<tr><td colspan="5"><div class="empty-state">
      <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <p>Nenhum registro encontrado</p></div></td></tr>`;
    renderPagination(data); return;
  }

  tbody.innerHTML = data.data.map(r => `
    <tr class="${state.selected.has(r.id)?'selected':''}" data-id="${r.id}">
      <td><input type="checkbox" class="row-check" data-id="${r.id}" ${state.selected.has(r.id)?'checked':''}
          onchange="toggleRow(this)"></td>
      <td><span class="tag tag-gray">${esc(r.id)}</span></td>
      <td><strong>${esc(r.Nome)}</strong></td>
      <td><span class="truncate" title="${esc(r.Restricao1)}">${r.Restricao1 ? esc(r.Restricao1) : '<span style="color:var(--text2)">—</span>'}</span></td>
      <td>
        <div class="row-actions">
          <button class="action-btn view" title="Visualizar" onclick="viewRecord(${r.id})">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
          <button class="action-btn edit" title="Editar" onclick="openModal(${r.id})">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          </button>
          <button class="action-btn dup" title="Duplicar" onclick="duplicateRecord(${r.id})">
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

// ── Pagination ─────────────────────────────────────────────────────────────────
function renderPagination(data) {
  const from = data.total === 0 ? 0 : (data.page - 1) * data.limit + 1;
  const to   = Math.min(data.page * data.limit, data.total);
  document.getElementById('paginationInfo').textContent = `Mostrando ${from}–${to} de ${data.total}`;

  const wrap = document.getElementById('pageButtons');
  const pages = data.totalPages, cur = data.page;
  let btns = `<button class="page-btn" onclick="goPage(${cur-1})" ${cur<=1?'disabled':''}>← Anterior</button>`;
  for (const p of pageRange(cur, pages)) {
    btns += p === '…'
      ? `<button class="page-btn" disabled>…</button>`
      : `<button class="page-btn ${p===cur?'active':''}" onclick="goPage(${p})">${p}</button>`;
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
  r.push(total); return r;
}
function goPage(p) { if (p < 1 || p > state.totalPages) return; state.page = p; loadTable(); }

// ── Stats ──────────────────────────────────────────────────────────────────────
async function loadStats() {
  const s = await api({action:'stats'});
  document.getElementById('statTotal').textContent        = s.total.toLocaleString('pt-BR');
  document.getElementById('statNomes').textContent        = s.nomes.toLocaleString('pt-BR');
  document.getElementById('statRestricoes').textContent   = s.restricoes.toLocaleString('pt-BR');
  document.getElementById('statSemRestricao').textContent = s.semRestricao.toLocaleString('pt-BR');
}

// ── Filters (toolbar) ──────────────────────────────────────────────────────────
async function loadFilters() {
  const f = await api({action:'filters'});

  const selNome = document.getElementById('filterNome');
  f.nomes.forEach(n => { const o = document.createElement('option'); o.value = n; o.textContent = n; selNome.appendChild(o); });

  const selRes1 = document.getElementById('filterRes1');
  f.res1s.forEach(r => { const o = document.createElement('option'); o.value = r; o.textContent = r; selRes1.appendChild(o); });
}

// ── Form Options (cascade) ─────────────────────────────────────────────────────
function getFormFilters() {
  return {
    nome: document.getElementById('fNome').value.trim(),
    res1: document.getElementById('fRes1').value.trim(),
  };
}

let optionsTimer;
function scheduleReloadOptions() {
  clearTimeout(optionsTimer);
  optionsTimer = setTimeout(loadFormOptions, 300);
}

async function loadFormOptions() {
  const opts = await api({action: 'form_options', ...getFormFilters()});
  fillDatalist('dlNome', opts.nomes || []);
  fillDatalist('dlRes1', opts.res1s || []);
}

function fillDatalist(id, values) {
  const dl = document.getElementById(id);
  if (!dl) return;
  dl.innerHTML = '';
  values.forEach(v => { const o = document.createElement('option'); o.value = v; dl.appendChild(o); });
}

// ── Selection ──────────────────────────────────────────────────────────────────
function toggleRow(cb) {
  const id = parseInt(cb.dataset.id);
  if (cb.checked) state.selected.add(id); else state.selected.delete(id);
  cb.closest('tr').classList.toggle('selected', cb.checked);
  updateBulkBar(); updateCheckAll();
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
  const n = state.selected.size;
  document.getElementById('bulkCount').textContent = `${n} selecionado${n!==1?'s':''}`;
  document.getElementById('bulkBar').classList.toggle('show', n > 0);
}
function updateCheckAll() {
  const all = document.querySelectorAll('.row-check');
  const chk = document.getElementById('checkAll');
  if (!all.length) { chk.checked = false; chk.indeterminate = false; return; }
  const cnt = [...all].filter(c=>c.checked).length;
  chk.checked = cnt === all.length;
  chk.indeterminate = cnt > 0 && cnt < all.length;
}

// ── CRUD ───────────────────────────────────────────────────────────────────────
async function openModal(id = null) {
  state.editId = id;
  document.getElementById('modalTitle').textContent = id ? 'Editar Perfil' : 'Adicionar Perfil';
  clearForm();
  await loadFormOptions();
  if (id) {
    const r = await api({action:'get', id});
    document.getElementById('fNome').value = r.Nome       ?? '';
    document.getElementById('fRes1').value = r.Restricao1 ?? '';
  }
  document.getElementById('formModal').classList.add('open');
}
function closeModal() { document.getElementById('formModal').classList.remove('open'); }
function clearForm() {
  document.getElementById('fNome').value = '';
  document.getElementById('fRes1').value = '';
}

async function saveRecord() {
  const body = {
    Nome:       document.getElementById('fNome').value.trim(),
    Restricao1: document.getElementById('fRes1').value.trim(),
  };

  const btn = document.getElementById('btnSave');
  btn.disabled = true;

  const res = state.editId
    ? await api({action:'update', id:state.editId}, body)
    : await api({action:'create'}, body);

  btn.disabled = false;
  if (res.error) { toast(res.error, 'error'); return; }

  toast(state.editId ? 'Registro atualizado!' : 'Registro criado!', 'success');
  closeModal(); loadTable(); loadStats();
}

async function viewRecord(id) {
  const r = await api({action:'get', id});
  if (r.error) { toast(r.error, 'error'); return; }

  const fields = [
    { label: 'ID',          value: r.id,         full: false },
    { label: 'Nome',        value: r.Nome,        full: false },
    { label: 'Restrição 1', value: r.Restricao1,  full: true  },
  ];

  document.getElementById('viewModalBody').innerHTML = `
    <div class="view-grid">
      ${fields.map(f => {
        const val = f.value !== null && f.value !== undefined && String(f.value) !== ''
          ? esc(String(f.value)) : null;
        return `<div class="view-field${f.full?' full':''}">
          <span class="view-label">${f.label}</span>
          <div class="view-value${val?'':' empty'}">${val ?? '—'}</div>
        </div>`;
      }).join('')}
    </div>`;

  document.getElementById('viewBtnEdit').onclick = () => { closeViewModal(); openModal(id); };
  document.getElementById('viewModal').classList.add('open');
}
function closeViewModal() { document.getElementById('viewModal').classList.remove('open'); }

async function duplicateRecord(id) {
  const res = await api({action:'duplicate', id});
  if (res.error) { toast(res.error, 'error'); return; }
  toast('Registro duplicado! Abrindo para edição…', 'success');
  loadTable(); loadStats(); openModal(res.id);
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
  loadTable(); loadStats(); updateBulkBar();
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
    state.selected.clear(); updateBulkBar();
    if (state.page > 1) state.page = 1;
    loadTable(); loadStats();
    document.getElementById('btnConfirmDel').onclick = confirmDelete;
  };
  document.getElementById('confirmModal').classList.add('open');
}

// ── Toast ──────────────────────────────────────────────────────────────────────
function toast(msg, type = 'success') {
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
    ${type==='success'?'<polyline points="20 6 9 17 4 12"/>':'<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>'}
    </svg>${msg}`;
  document.getElementById('toastContainer').appendChild(t);
  requestAnimationFrame(() => t.classList.add('show'));
  setTimeout(() => { t.classList.remove('show'); setTimeout(()=>t.remove(),300); }, 3500);
}

// ── Events ─────────────────────────────────────────────────────────────────────
let searchTimer;
document.getElementById('searchInput').addEventListener('input', function() {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => { state.search = this.value; state.page = 1; loadTable(); }, 350);
});
document.getElementById('filterNome').addEventListener('change',  function() { state.nome  = this.value; state.page = 1; loadTable(); });
document.getElementById('filterRes1').addEventListener('change',  function() { state.res1  = this.value; state.page = 1; loadTable(); });
document.getElementById('filterLimit').addEventListener('change', function() { state.limit = parseInt(this.value); state.page = 1; loadTable(); });

['formModal','confirmModal','viewModal'].forEach(id => {
  document.getElementById(id).addEventListener('click', function(e) {
    if (e.target === this) {
      if (id === 'formModal') closeModal();
      else if (id === 'viewModal') closeViewModal();
      else closeConfirm();
    }
  });
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') { closeModal(); closeConfirm(); closeViewModal(); }
});

// ── Init ───────────────────────────────────────────────────────────────────────
loadStats();
loadFilters();
loadTable();
</script>
</body>
</html>
