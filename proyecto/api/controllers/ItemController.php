<?php
// api/controllers/ItemController.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Personal.php';
session_start();

$db = (new Database())->getConnection();
$item = new Personal($db);

$method = $_SERVER['REQUEST_METHOD'];
$user = $_SESSION['user'] ?? null;
if (!$user) { http_response_code(401); echo json_encode(['error'=>'No autenticado']); exit; }

switch($method) {
    case 'GET':
        if (!empty($_GET['id'])) {
            echo json_encode($item->getById($_GET['id']));
        } else {
            if ($user['rol'] == 'empleado') {
                echo json_encode($item->listAll());
            } else {
                echo json_encode($item->listByUser($user['id']));
            }
        }
        break;
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $item->titulo = $data['titulo'] ?? '';
        $item->descripcion = $data['descripcion'] ?? '';
        $item->creado_por = $user['id'];
        if (!$item->titulo) { http_response_code(422); echo json_encode(['error'=>'titulo required']); exit; }
        if ($item->create()) echo json_encode(['success'=>true]);
        else { http_response_code(500); echo json_encode(['error'=>'Error crear']); }
        break;
    case 'PUT':
        parse_str(file_get_contents('php://input'), $putvars);
        $item->id = $putvars['id'] ?? null;
        $item->titulo = $putvars['titulo'] ?? null;
        $item->descripcion = $putvars['descripcion'] ?? null;
        if (!$item->id) { http_response_code(422); echo json_encode(['error'=>'id required']); exit; }
        // if not empleado, ensure owner
        if ($user['rol'] != 'empleado') {
            $existing = $item->getById($item->id);
            if (!$existing || $existing['creado_por'] != $user['id']) { http_response_code(403); echo json_encode(['error'=>'No autorizado']); exit; }
        }
        if ($item->update()) echo json_encode(['success'=>true]);
        else { http_response_code(500); echo json_encode(['error'=>'Error update']); }
        break;
    case 'DELETE':
        parse_str(file_get_contents('php://input'), $delvars);
        $item->id = $delvars['id'] ?? null;
        if (!$item->id) { http_response_code(422); echo json_encode(['error'=>'id required']); exit; }
        if ($user['rol'] != 'empleado') {
            $existing = $item->getById($item->id);
            if (!$existing || $existing['creado_por'] != $user['id']) { http_response_code(403); echo json_encode(['error'=>'No autorizado']); exit; }
        }
        if ($item->delete()) echo json_encode(['success'=>true]);
        else { http_response_code(500); echo json_encode(['error'=>'Error delete']); }
        break;
    default:
        http_response_code(405); echo json_encode(['error'=>'Method not allowed']);
}
