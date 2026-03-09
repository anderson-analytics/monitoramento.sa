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
        $offset = ($page - 1) * $limit;

        $where  = [];
        $params = [];
        $types  = '';

        if ($search !== '') {
            $w = '(IDUSUARIO LIKE ? OR APLICACAO LIKE ? OR ABA LIKE ? OR DADOS LIKE ? OR TIPO LIKE ?)';
            $where[] = $w;
            $s = "%$search%";
            $params  = array_merge($params, [$s,$s,$s,$s,$s]);
            $types  .= 'sssss';
        }
        if ($tipo !== '') {
            $where[]  = 'TIPO = ?';
            $params[] = $tipo;
            $types   .= 's';
        }
        if ($app !== '') {
            $where[]  = 'APLICACAO = ?';
            $params[] = $app;
            $types   .= 's';
        }

        $sql_where = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $stmt = $conn->prepare("SELECT COUNT(*) FROM restricaomonit $sql_where");
        if ($params) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $total = $stmt->get_result()->fetch_row()[0];

        $stmt = $conn->prepare(
            "SELECT id, IDUSUARIO, APLICACAO, ABA, DADOS, TIPO, idPerfil
             FROM restricaomonit $sql_where
             ORDER BY id DESC LIMIT ? OFFSET ?"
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

        $r = $conn->query("SELECT COUNT(*) FROM restricaomonit");
        $stats['total'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT COUNT(DISTINCT IDUSUARIO) FROM restricaomonit");
        $stats['usuarios'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT COUNT(DISTINCT APLICACAO) FROM restricaomonit");
        $stats['aplicacoes'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT COUNT(DISTINCT idPerfil) FROM restricaomonit WHERE idPerfil IS NOT NULL");
        $stats['perfis'] = (int)$r->fetch_row()[0];

        $r = $conn->query("SELECT TIPO, COUNT(*) as total FROM restricaomonit GROUP BY TIPO ORDER BY total DESC");
        $stats['por_tipo'] = $r->fetch_all(MYSQLI_ASSOC);

        $r = $conn->query("SELECT APLICACAO, COUNT(*) as total FROM restricaomonit GROUP BY APLICACAO ORDER BY total DESC LIMIT 5");
        $stats['por_app'] = $r->fetch_all(MYSQLI_ASSOC);

        echo json_encode($stats);
        break;

    // ── RELATÓRIO POR USUÁRIO ─────────────────────────────────────────────────
    case 'relatorio_usuarios':
        $search = trim($_GET['search'] ?? '');
        $where  = '';
        $params = [];
        $types  = '';

        if ($search !== '') {
            $where    = 'WHERE IDUSUARIO LIKE ?';
            $params[] = "%$search%";
            $types   .= 's';
        }

        $sql = "SELECT IDUSUARIO, APLICACAO,
                       GROUP_CONCAT(DISTINCT ABA ORDER BY ABA SEPARATOR '||') AS abas,
                       COUNT(*) AS qtd
                FROM restricaomonit
                $where
                GROUP BY IDUSUARIO, APLICACAO
                ORDER BY IDUSUARIO, APLICACAO";

        $stmt = $conn->prepare($sql);
        if ($params) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $grouped = [];
        foreach ($rows as $row) {
            $user = $row['IDUSUARIO'];
            if (!isset($grouped[$user])) {
                $grouped[$user] = ['IDUSUARIO' => $user, 'aplicacoes' => [], 'total' => 0];
            }
            $grouped[$user]['aplicacoes'][] = [
                'nome' => $row['APLICACAO'],
                'abas' => $row['abas'] ? explode('||', $row['abas']) : [],
                'qtd'  => (int)$row['qtd'],
            ];
            $grouped[$user]['total'] += (int)$row['qtd'];
        }

        echo json_encode(array_values($grouped));
        break;

    // ── FILTERS META ──────────────────────────────────────────────────────────
    case 'filters':
        $tipos = $conn->query("SELECT DISTINCT TIPO FROM restricaomonit WHERE TIPO != '' ORDER BY TIPO")->fetch_all(MYSQLI_ASSOC);
        $apps  = $conn->query("SELECT DISTINCT APLICACAO FROM restricaomonit WHERE APLICACAO != '' ORDER BY APLICACAO")->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['tipos' => $tipos, 'apps' => $apps]);
        break;

    // ── FORM OPTIONS (cascade) ────────────────────────────────────────────────
    case 'form_options':
        $fApp     = trim($_GET['app']     ?? '');
        $fUsuario = trim($_GET['usuario'] ?? '');
        $fAba     = trim($_GET['aba']     ?? '');
        $fTipo    = trim($_GET['tipo']    ?? '');
        $fPerfil  = trim($_GET['perfil']  ?? '');

        $fieldMap = [
            'usuarios' => ['col' => 'IDUSUARIO', 'check' => "IDUSUARIO != ''"],
            'apps'     => ['col' => 'APLICACAO',  'check' => "APLICACAO != ''"],
            'abas'     => ['col' => 'ABA',        'check' => "ABA != ''"],
            'tipos'    => ['col' => 'TIPO',       'check' => "TIPO != ''"],
            'perfis'   => ['col' => 'idPerfil',   'check' => 'idPerfil IS NOT NULL'],
        ];

        $out = [];
        foreach ($fieldMap as $key => $info) {
            $col    = $info['col'];
            $where  = [$info['check']];
            $params = [];
            $types  = '';

            if ($col !== 'APLICACAO'  && $fApp     !== '') { $where[] = 'APLICACAO = ?';  $params[] = $fApp;         $types .= 's'; }
            if ($col !== 'IDUSUARIO'  && $fUsuario !== '') { $where[] = 'IDUSUARIO = ?';  $params[] = $fUsuario;     $types .= 's'; }
            if ($col !== 'ABA'        && $fAba     !== '') { $where[] = 'ABA = ?';        $params[] = $fAba;         $types .= 's'; }
            if ($col !== 'TIPO'       && $fTipo    !== '') { $where[] = 'TIPO = ?';       $params[] = $fTipo;        $types .= 's'; }
            if ($col !== 'idPerfil'   && $fPerfil  !== '') { $where[] = 'idPerfil = ?';   $params[] = (int)$fPerfil; $types .= 'i'; }

            $sql  = "SELECT DISTINCT $col as v FROM restricaomonit WHERE " . implode(' AND ', $where) . " ORDER BY $col";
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
        $stmt = $conn->prepare("SELECT * FROM restricaomonit WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row  = $stmt->get_result()->fetch_assoc();
        echo json_encode($row ?: ['error' => 'Não encontrado']);
        break;

    // ── CREATE ────────────────────────────────────────────────────────────────
    case 'create':
        $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $f    = sanitize($body);

        $stmt = $conn->prepare(
            "INSERT INTO restricaomonit (IDUSUARIO, APLICACAO, ABA, DADOS, TIPO, idPerfil)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sssssi', $f['IDUSUARIO'], $f['APLICACAO'], $f['ABA'], $f['DADOS'], $f['TIPO'], $f['idPerfil']);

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
        $f    = sanitize($body);

        $stmt = $conn->prepare(
            "UPDATE restricaomonit
             SET IDUSUARIO=?, APLICACAO=?, ABA=?, DADOS=?, TIPO=?, idPerfil=?
             WHERE id=?"
        );
        $stmt->bind_param('sssssii', $f['IDUSUARIO'], $f['APLICACAO'], $f['ABA'], $f['DADOS'], $f['TIPO'], $f['idPerfil'], $id);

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
        $stmt = $conn->prepare("SELECT IDUSUARIO, APLICACAO, ABA, DADOS, TIPO, idPerfil FROM restricaomonit WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row  = $stmt->get_result()->fetch_assoc();

        if (!$row) {
            http_response_code(404);
            echo json_encode(['error' => 'Registro não encontrado']);
            break;
        }

        $ins = $conn->prepare(
            "INSERT INTO restricaomonit (IDUSUARIO, APLICACAO, ABA, DADOS, TIPO, idPerfil)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $ins->bind_param('sssssi', $row['IDUSUARIO'], $row['APLICACAO'], $row['ABA'], $row['DADOS'], $row['TIPO'], $row['idPerfil']);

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
        $stmt = $conn->prepare("DELETE FROM restricaomonit WHERE id = ?");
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
        $stmt   = $conn->prepare("DELETE FROM restricaomonit WHERE id IN ($placeholders)");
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
function sanitize(array $d): array {
    return [
        'IDUSUARIO' => substr(trim($d['IDUSUARIO'] ?? ''), 0, 50),
        'APLICACAO'  => substr(trim($d['APLICACAO']  ?? ''), 0, 50),
        'ABA'        => substr(trim($d['ABA']        ?? ''), 0, 150),
        'DADOS'      => substr(trim($d['DADOS']      ?? ''), 0, 500),
        'TIPO'       => substr(trim($d['TIPO']       ?? ''), 0, 50),
        'idPerfil'   => isset($d['idPerfil']) && $d['idPerfil'] !== '' ? (int)$d['idPerfil'] : null,
    ];
}
