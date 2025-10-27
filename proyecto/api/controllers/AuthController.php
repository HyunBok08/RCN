<?php
// api/controllers/AuthController.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Usuario.php';
session_start();

$db = (new Database())->getConnection();
$usuario = new Usuario($db);

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

switch($action) {
    case 'register':
        if (!$input) { http_response_code(400); echo json_encode(['error'=>'No input']); exit; }
        $usuario->nombre = $input['nombre'] ?? '';
        $usuario->correo = $input['correo'] ?? '';
        $usuario->password = password_hash($input['password'] ?? '', PASSWORD_BCRYPT);
        $usuario->rol = in_array($input['rol'] ?? 'usuario', ['usuario','empleado']) ? $input['rol'] : 'usuario';
        $usuario->telefono = $input['telefono'] ?? null;
        $usuario->direccion = $input['direccion'] ?? null;

        if ($usuario->existsByEmail()) {
            http_response_code(409);
            echo json_encode(['error'=>'El correo ya está registrado']);
            exit;
        }
        if ($usuario->create()) {
            echo json_encode(['success'=>true, 'message'=>'Registrado correctamente']);
        } else {
            http_response_code(500);
            echo json_encode(['error'=>'No se pudo registrar']);
        }
        break;

    case 'login':
        if (!$input) { http_response_code(400); echo json_encode(['error'=>'No input']); exit; }
        $usuario->correo = $input['correo'] ?? '';
        $user = $usuario->findByEmail();
        if (!$user) { http_response_code(401); echo json_encode(['error'=>'Credenciales inválidas']); exit; }
        if (!password_verify($input['password'] ?? '', $user['password'])) {
            http_response_code(401); echo json_encode(['error'=>'Credenciales inválidas']); exit;
        }
        // login ok
        $_SESSION['user'] = [
            'id' => $user['id'],
            'nombre' => $user['nombre'],
            'correo' => $user['correo'],
            'rol' => $user['rol']
        ];
        echo json_encode(['success'=>true, 'user'=>$_SESSION['user']]);
        break;

    case 'logout':
        session_unset(); session_destroy();
        echo json_encode(['success'=>true]);
        break;

    case 'me':
        echo json_encode(['user' => $_SESSION['user'] ?? null]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error'=>'Acción no válida']);
        break;
}
