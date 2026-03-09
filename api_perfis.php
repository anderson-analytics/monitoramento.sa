<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);

require_once 'config.php';

$action = $_GET['action'] ?? '';
$conn   = getConnection();

switch ($action) {

    // ── LIST ──────────────────────────────────────────────────────────────────
    case 'list':
        $page   = max(1, (int)($_GET['page']   ?? 1));
        $limit  = max(1, (int)($_GET['limit']  ?? 10));
        $search = trim($_GET['search'] ?? '');
        $nome   = trim($_GET['nome']   ?? '');
        $res1   = trim($_GET['res1']   ?? '');
        $offset = ($page - 1) * $limit;

        $where  = [];
        $params = [];
        $types  = '';

        if ($search !== '') {
            $where[] = '(Nome LIKE ? OR Restricao1 LIKE ?)';
            $s = "%$search%";
            $params = array_merge($params, [$s, $s]);
            $types .= 'ss';
        }
        if ($nome !== '') { $where[] = 'Nome = ?';       $params[] = $nome; $types .= 's'; }
        if ($res1 !== '') { $where[] = 'Restricao1 = ?'; $params[] = $res1; $types .= 's'; }

        $sql_where = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $stmt = $conn->prepare("SELECT COUNT(*) FROM perfil $sql_where");
        if ($params) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $total = $stmt->get_result()->fetch_row()[0];

        $stmt = $conn->prepare(
            "SELECT id, Nome, Restricao1 FROM perfil $sql_where ORDER BY id DESC LIMIT ? OFFSET ?"
        );
        $params[] = $limit;
        $params[] = $offset;
        $types   .= 'ii';
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            'data'       => $rows,
            'total'      => (int)$total,
            'page'       => $page,
            'limit'      => $limit,
            'totalPages' => (int)ceil($total / $limit),
        ]);
        break;

    // ── STATS ─────────────────────────────────────────────────────────────────
    case 'stats':
        $stats = [];

        $r = $conn->query("SELECT COUNT(*) FROM perfil");
        $stats['total'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT COUNT(DISTINCT Nome) FROM perfil WHERE Nome != ''");
        $stats['nomes'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT COUNT(DISTINCT Restricao1) FROM perfil WHERE Restricao1 != ''");
        $stats['restricoes'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT COUNT(*) FROM perfil WHERE Restricao1 = '' OR Restricao1 IS NULL");
        $stats['semRestricao'] = (int)$r->fetch_row()[0];

        echo json_encode($stats);
        break;

    // ── FILTERS META ──────────────────────────────────────────────────────────
    case 'filters':
        $nomes = $conn->query("SELECT DISTINCT Nome FROM perfil WHERE Nome != '' ORDER BY Nome")->fetch_all(MYSQLI_ASSOC);
        $res1s = $conn->query("SELECT DISTINCT Restricao1 FROM perfil WHERE Restricao1 != '' ORDER BY Restricao1")->fetch_all(MYSQLI_ASSOC);
        echo json_encode([
            'nomes' => array_column($nomes, 'Nome'),
            'res1s' => array_column($res1s, 'Restricao1'),
        ]);
        break;

    // ── FORM OPTIONS (cascade) ────────────────────────────────────────────────
    case 'form_options':
        $fNome = trim($_GET['nome'] ?? '');
        $fRes1 = trim($_GET['res1'] ?? '');

        $fieldMap = [
            'nomes' => ['col' => 'Nome',       'check' => "Nome != ''"],
            'res1s' => ['col' => 'Restricao1', 'check' => "Restricao1 != ''"],
        ];

        $out = [];
        foreach ($fieldMap as $key => $info) {
            $col    = $info['col'];
            $where  = [$info['check']];
            $params = [];
            $types  = '';

            if ($col !== 'Nome'       && $fNome !== '') { $where[] = 'Nome = ?';       $params[] = $fNome; $types .= 's'; }
            if ($col !== 'Restricao1' && $fRes1 !== '') { $where[] = 'Restricao1 = ?'; $params[] = $fRes1; $types .= 's'; }

            $sql  = "SELECT DISTINCT $col as v FROM perfil WHERE " . implode(' AND ', $where) . " ORDER BY $col";
            $stmt = $conn->prepare($sql);
            if ($params) $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $out[$key] = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'v');
        }

        echo json_encode($out);
        break;

    // ── GET SINGLE ────────────────────────────────────────────────────────────
    case 'get':
        $id   = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare("SELECT * FROM perfil WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row  = $stmt->get_result()->fetch_assoc();
        echo json_encode($row ?: ['error' => 'Não encontrado']);
        break;

    // ── CREATE ────────────────────────────────────────────────────────────────
    case 'create':
        $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $f    = sanitizePerfil($body);

        $stmt = $conn->prepare("INSERT INTO perfil (Nome, Restricao1) VALUES (?, ?)");
        $stmt->bind_param('ss', $f['Nome'], $f['Restricao1']);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'id' => $conn->insert_id]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => $stmt->error]);
        }
        break;

    // ── UPDATE ────────────────────────────────────────────────────────────────
    case 'update':
        $id   = (int)($_GET['id'] ?? 0);
        $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $f    = sanitizePerfil($body);

        $stmt = $conn->prepare("UPDATE perfil SET Nome=?, Restricao1=? WHERE id=?");
        $stmt->bind_param('ssi', $f['Nome'], $f['Restricao1'], $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => $stmt->error]);
        }
        break;

    // ── DUPLICATE ─────────────────────────────────────────────────────────────
    case 'duplicate':
        $id   = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare("SELECT Nome, Restricao1 FROM perfil WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row  = $stmt->get_result()->fetch_assoc();

        if (!$row) { http_response_code(404); echo json_encode(['error' => 'Não encontrado']); break; }

        $ins = $conn->prepare("INSERT INTO perfil (Nome, Restricao1) VALUES (?, ?)");
        $ins->bind_param('ss', $row['Nome'], $row['Restricao1']);

        if ($ins->execute()) {
            echo json_encode(['success' => true, 'id' => $conn->insert_id]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => $ins->error]);
        }
        break;

    // ── DELETE ────────────────────────────────────────────────────────────────
    case 'delete':
        $id   = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM perfil WHERE id = ?");
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => $stmt->error]);
        }
        break;

    // ── DELETE BULK ───────────────────────────────────────────────────────────
    case 'delete_bulk':
        $body = json_decode(file_get_contents('php://input'), true);
        $ids  = array_map('intval', $body['ids'] ?? []);
        if (!$ids) { echo json_encode(['success' => true]); break; }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types  = str_repeat('i', count($ids));
        $stmt   = $conn->prepare("DELETE FROM perfil WHERE id IN ($placeholders)");
        $stmt->bind_param($types, ...$ids);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'deleted' => $stmt->affected_rows]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => $stmt->error]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Ação inválida']);
}

$conn->close();

// ── helpers ──────────────────────────────────────────────────────────────────
function sanitizePerfil(array $d): array {
    return [
        'Nome'       => substr(trim($d['Nome']       ?? ''), 0, 50),
        'Restricao1' => substr(trim($d['Restricao1'] ?? ''), 0, 50),
    ];
}
