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
        $tipo   = trim($_GET['tipo']   ?? '');
        $app    = trim($_GET['app']    ?? '');
        $perfil = trim($_GET['perfil'] ?? '');
        $offset = ($page - 1) * $limit;

        $where  = [];
        $params = [];
        $types  = '';

        if ($search !== '') {
            $where[] = '(aplicacao LIKE ? OR titulo LIKE ? OR subtitulo LIKE ? OR Perfil LIKE ? OR link LIKE ?)';
            $s = "%$search%";
            $params = array_merge($params, [$s,$s,$s,$s,$s]);
            $types .= 'sssss';
        }
        if ($tipo   !== '') { $where[] = 'Tipo = ?';      $params[] = (int)$tipo; $types .= 'i'; }
        if ($app    !== '') { $where[] = 'aplicacao = ?'; $params[] = $app;        $types .= 's'; }
        if ($perfil !== '') { $where[] = 'Perfil = ?';    $params[] = $perfil;     $types .= 's'; }

        $sql_where = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $stmt = $conn->prepare("SELECT COUNT(*) FROM APLICACAO $sql_where");
        if ($params) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $total = $stmt->get_result()->fetch_row()[0];

        $stmt = $conn->prepare(
            "SELECT id, Perfil, idCustomProperties, aplicacao, imagem, titulo, subtitulo, Tipo, link, link2
             FROM APLICACAO $sql_where ORDER BY id DESC LIMIT ? OFFSET ?"
        );
        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';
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
        $r = $conn->query("SELECT COUNT(*) FROM APLICACAO");
        $stats['total'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT COUNT(DISTINCT aplicacao) FROM APLICACAO WHERE aplicacao != ''");
        $stats['aplicacoes'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT COUNT(DISTINCT Tipo) FROM APLICACAO");
        $stats['tipos'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT COUNT(DISTINCT Perfil) FROM APLICACAO WHERE Perfil IS NOT NULL AND Perfil != '' AND Perfil != '0'");
        $stats['perfis'] = (int)$r->fetch_row()[0];

        echo json_encode($stats);
        break;

    // ── FILTERS META ──────────────────────────────────────────────────────────
    case 'filters':
        $apps   = $conn->query("SELECT DISTINCT aplicacao FROM APLICACAO WHERE aplicacao != '' ORDER BY aplicacao")->fetch_all(MYSQLI_ASSOC);
        $tipos  = $conn->query("SELECT DISTINCT Tipo FROM APLICACAO ORDER BY Tipo")->fetch_all(MYSQLI_ASSOC);
        $perfis = $conn->query("SELECT DISTINCT Perfil FROM APLICACAO WHERE Perfil IS NOT NULL AND Perfil != '' AND Perfil != '0' ORDER BY Perfil")->fetch_all(MYSQLI_ASSOC);
        echo json_encode([
            'apps'  => array_column($apps,  'aplicacao'),
            'tipos' => array_column($tipos, 'Tipo'),
            'perfis'=> array_column($perfis,'Perfil'),
        ]);
        break;

    // ── FORM OPTIONS (cascade) ────────────────────────────────────────────────
    case 'form_options':
        $fApp    = trim($_GET['app']    ?? '');
        $fTipo   = trim($_GET['tipo']   ?? '');
        $fPerfil = trim($_GET['perfil'] ?? '');

        $fieldMap = [
            'apps'    => ['col' => 'aplicacao', 'check' => "aplicacao != ''"],
            'titulos' => ['col' => 'titulo',    'check' => "titulo IS NOT NULL AND titulo != ''"],
            'tipos'   => ['col' => 'Tipo',      'check' => 'Tipo IS NOT NULL'],
            'perfis'  => ['col' => 'Perfil',    'check' => "Perfil IS NOT NULL AND Perfil != '' AND Perfil != '0'"],
            'links'   => ['col' => 'link',      'check' => "link IS NOT NULL AND link != ''"],
            'links2'  => ['col' => 'link2',     'check' => "link2 IS NOT NULL AND link2 != ''"],
        ];

        $out = [];
        foreach ($fieldMap as $key => $info) {
            $col    = $info['col'];
            $where  = [$info['check']];
            $params = [];
            $types  = '';

            if ($col !== 'aplicacao' && $fApp    !== '') { $where[] = 'aplicacao = ?'; $params[] = $fApp;       $types .= 's'; }
            if ($col !== 'Tipo'      && $fTipo   !== '') { $where[] = 'Tipo = ?';      $params[] = (int)$fTipo; $types .= 'i'; }
            if ($col !== 'Perfil'    && $fPerfil !== '') { $where[] = 'Perfil = ?';    $params[] = $fPerfil;    $types .= 's'; }

            $sql  = "SELECT DISTINCT $col as v FROM APLICACAO WHERE " . implode(' AND ', $where) . " ORDER BY $col";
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
        $stmt = $conn->prepare("SELECT * FROM APLICACAO WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row  = $stmt->get_result()->fetch_assoc();
        echo json_encode($row ?: ['error' => 'Não encontrado']);
        break;

    // ── CREATE ────────────────────────────────────────────────────────────────
    case 'create':
        $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $f    = sanitizeApp($body);

        $stmt = $conn->prepare(
            "INSERT INTO APLICACAO (Perfil, idCustomProperties, aplicacao, imagem, titulo, subtitulo, Tipo, link, link2)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('ssssssiss',
            $f['Perfil'], $f['idCustomProperties'], $f['aplicacao'],
            $f['imagem'], $f['titulo'], $f['subtitulo'],
            $f['Tipo'], $f['link'], $f['link2']
        );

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
        $f    = sanitizeApp($body);

        $stmt = $conn->prepare(
            "UPDATE APLICACAO
             SET Perfil=?, idCustomProperties=?, aplicacao=?, imagem=?, titulo=?, subtitulo=?, Tipo=?, link=?, link2=?
             WHERE id=?"
        );
        $stmt->bind_param('ssssssissi',
            $f['Perfil'], $f['idCustomProperties'], $f['aplicacao'],
            $f['imagem'], $f['titulo'], $f['subtitulo'],
            $f['Tipo'], $f['link'], $f['link2'], $id
        );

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
        $stmt = $conn->prepare(
            "SELECT Perfil, idCustomProperties, aplicacao, imagem, titulo, subtitulo, Tipo, link, link2
             FROM APLICACAO WHERE id = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if (!$row) { http_response_code(404); echo json_encode(['error' => 'Não encontrado']); break; }

        $ins = $conn->prepare(
            "INSERT INTO APLICACAO (Perfil, idCustomProperties, aplicacao, imagem, titulo, subtitulo, Tipo, link, link2)
             VALUES (?,?,?,?,?,?,?,?,?)"
        );
        $ins->bind_param('ssssssiss',
            $row['Perfil'], $row['idCustomProperties'], $row['aplicacao'],
            $row['imagem'], $row['titulo'], $row['subtitulo'],
            $row['Tipo'], $row['link'], $row['link2']
        );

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
        $stmt = $conn->prepare("DELETE FROM APLICACAO WHERE id = ?");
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
        $stmt   = $conn->prepare("DELETE FROM APLICACAO WHERE id IN ($placeholders)");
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
function sanitizeApp(array $d): array {
    return [
        'Perfil'             => substr(trim($d['Perfil']             ?? ''), 0, 37),
        'idCustomProperties' => substr(trim($d['idCustomProperties'] ?? ''), 0, 500),
        'aplicacao'          => substr(trim($d['aplicacao']          ?? ''), 0, 150),
        'imagem'             => substr(trim($d['imagem']             ?? ''), 0, 400),
        'titulo'             => substr(trim($d['titulo']             ?? ''), 0, 150),
        'subtitulo'          => substr(trim($d['subtitulo']          ?? ''), 0, 500),
        'Tipo'               => isset($d['Tipo']) && $d['Tipo'] !== '' ? (int)$d['Tipo'] : 0,
        'link'               => substr(trim($d['link']               ?? ''), 0, 150),
        'link2'              => substr(trim($d['link2']              ?? ''), 0, 150),
    ];
}
