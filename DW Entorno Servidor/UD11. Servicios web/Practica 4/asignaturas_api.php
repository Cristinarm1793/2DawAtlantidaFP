<?php

require_once 'conexion.php';

header('Content-Type: application/json; charset=utf-8');

function responder(int $estado, array $datos): never
{
    http_response_code($estado);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function obtener($conexion, $id)
{
    $sql = 'SELECT * FROM asignaturas WHERE id_asignatura = ?';

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

function validarDatos()
{
    $contenido = file_get_contents('php://input');
    $entrada = json_decode($contenido, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        responder(400, ['error' => 'JSON incorrecto']);
    }

    if (!is_array($entrada)) {
        responder(400, ['error' => 'Cuerpo incorrecto']);
    }

    $nombre = $entrada['nombre_asignatura'] ?? '';
    $creditos = $entrada['creditos'] ?? null;

    $errores = [];

    if (!is_string($nombre) || trim($nombre) === '') {
        $errores['nombre_asignatura'] = 'El nombre es obligatorio';
    }

    if (!is_int($creditos) || $creditos < 1 || $creditos > 60) {
        $errores['creditos'] = 'Debe ser un entero entre 1 y 60';
    }

    if ($errores !== []) {
        responder(422, [
            'error' => 'Datos inválidos',
            'fields' => $errores
        ]);
    }

    return [
        'nombre_asignatura' => trim($nombre),
        'creditos' => $creditos
    ];
}

function manejarGet($conexion, $id)
{
    if ($id !== null) {

        $asignatura = obtener($conexion, $id);

        if ($asignatura === null) {
            responder(404, ['error' => 'Asignatura no encontrada']);
        }

        responder(200, ['data' => $asignatura]);
    }

    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $limit = filter_input(INPUT_GET, 'limit', FILTER_VALIDATE_INT);

    $page = $page ?? 1;
    $limit = $limit ?? 3;

    if (
        $page === false || $limit === false ||
        $page < 1 || $limit < 1 || $limit > 100
    ) {

        responder(400, ['error' => 'Paginación inválida']);
    }

    $offset = ($page - 1) * $limit;

    $stmt = $conexion->prepare('SELECT COUNT(*) AS total FROM asignaturas');
    $stmt->execute();

    $fila = $stmt->get_result()->fetch_assoc();
    $total = (int) $fila['total'];

    $sql = 'SELECT * FROM asignaturas
            ORDER BY id_asignatura LIMIT ? OFFSET ?';

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('ii', $limit, $offset);
    $stmt->execute();

    $asignaturas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $paginas = (int) ($total / $limit);

    if ($total % $limit != 0) {
        $paginas++;
    }

    responder(200, [
        'data' => $asignaturas,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => $paginas
        ]
    ]);
}

function manejarPost($conexion)
{
    $datos = validarDatos();

    $nombre = $datos['nombre_asignatura'];
    $creditos = $datos['creditos'];

    $sql = 'INSERT INTO asignaturas (nombre_asignatura, creditos)
            VALUES (?, ?)';

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('si', $nombre, $creditos);
    $stmt->execute();

    // Recuperamos el ID generado automáticamente
    $id = $stmt->insert_id;

    header("Location: asignaturas_api.php?id=$id");

    responder(201, ['data' => obtener($conexion, $id)]);
}

function manejarPut($conexion, $id)
{
    if ($id === null) {
        responder(400, ['error' => 'El ID es obligatorio']);
    }

    $datos = validarDatos();

    $nombre = $datos['nombre_asignatura'];
    $creditos = $datos['creditos'];

    $sql = 'UPDATE asignaturas
            SET nombre_asignatura = ?, creditos = ?
            WHERE id_asignatura = ?';

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('sii', $nombre, $creditos, $id);
    $stmt->execute();

    $asignatura = obtener($conexion, $id);

    if ($asignatura === null) {
        responder(404, ['error' => 'Asignatura no encontrada']);
    }

    responder(200, ['data' => $asignatura]);
}

function manejarDelete($conexion, $id)
{
    if ($id === null) {
        responder(400, ['error' => 'El ID es obligatorio']);
    }

    $sql = 'DELETE FROM asignaturas WHERE id_asignatura = ?';

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        responder(404, ['error' => 'Asignatura no encontrada']);
    }

    http_response_code(204);
    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || ($id !== null && $id < 1)) {
    responder(400, ['error' => 'ID inválido']);
}

try {

    $conexion = conectar();

    switch ($metodo) {

        case 'GET':
            manejarGet($conexion, $id);
            break;

        case 'POST':
            manejarPost($conexion);
            break;

        case 'PUT':
            manejarPut($conexion, $id);
            break;

        case 'DELETE':
            manejarDelete($conexion, $id);
            break;

        default:
            header('Allow: GET, POST, PUT, DELETE');
            responder(405, ['error' => 'Método no permitido']);
    }
} catch (mysqli_sql_exception $error) {

    error_log($error->getMessage());

    responder(500, ['error' => 'Error interno del servidor']);
}
