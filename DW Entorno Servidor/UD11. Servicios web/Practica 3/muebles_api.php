<?php

require_once 'conexion.php';

header('Content-Type: application/json; charset=utf-8');

function responder(int $estado, array $datos): never
{
    http_response_code($estado);

    echo json_encode(
        $datos,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo !== 'GET') {
    header('Allow: GET');
    responder(405, ['error' => 'Método no permitido']);
}

$title = $_GET['title'] ?? '';
$company = $_GET['company'] ?? '';
$price = $_GET['price'] ?? null;

if (!is_string($title) || !is_string($company)) {
    responder(400, ['error' => 'Filtros incorrectos']);
}

$title = trim($title);
$company = trim($company);

if ($price !== null) {

    if (!is_numeric($price) || (float) $price < 0) {

        responder(400, [
            'error' => [
                'code' => 'INVALID_PRICE',
                'message' => 'El precio debe ser positivo'
            ]
        ]);
    }

    $price = (float) $price;
}

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$limit = filter_input(INPUT_GET, 'limit', FILTER_VALIDATE_INT);

$page = $page ?? 1;
$limit = $limit ?? 10;

if ($page === false || $limit === false ||
    $page < 1 || $limit < 1 || $limit > 100) {
    responder(400, ['error' => 'Paginación inválida']);
}

$offset = ($page - 1) * $limit;

try {

    $conexion = conectar();
    $condiciones = [];
    $tipos = '';
    $parametros = [];

    if ($title !== '') {
        $condiciones[] = 'title LIKE ?';
        $tipos .= 's';
        $parametros[] = '%' . $title . '%';
    }

    if ($company !== '') {
        $condiciones[] = 'company = ?';
        $tipos .= 's';
        $parametros[] = $company;
    }

    if ($price !== null) {
        $condiciones[] = 'price <= ?';
        $tipos .= 'd';
        $parametros[] = $price;
    }

    $where = '';

    if ($condiciones !== []) {
        $where = ' WHERE ' . implode(' AND ', $condiciones);
    }

    $sqlTotal = 'SELECT COUNT(*) AS total FROM muebles' . $where;

    $sentenciaTotal = $conexion->prepare($sqlTotal);

    if ($parametros !== []) {
        $sentenciaTotal->bind_param($tipos, ...$parametros);
    }

    $sentenciaTotal->execute();

    $resultadoTotal = $sentenciaTotal->get_result();
    $fila = $resultadoTotal->fetch_assoc();
    $total = (int) $fila['total'];

    $sql = 'SELECT id, title, company, image, price FROM muebles' . $where;

    $sql .= ' ORDER BY id LIMIT ? OFFSET ?';

    $tipos .= 'ii';
    $parametros[] = $limit;
    $parametros[] = $offset;
    $sentencia = $conexion->prepare($sql);
    $sentencia->bind_param($tipos, ...$parametros);
    $sentencia->execute();
    $resultado = $sentencia->get_result();
    $muebles = $resultado->fetch_all(MYSQLI_ASSOC);

    foreach ($muebles as $clave => $mueble) {
        $muebles[$clave]['price'] = (float) $mueble['price'];
    }

    $paginas = (int) ($total / $limit);

    if ($total % $limit != 0) {
        $paginas++;
    }

    responder(200, [
        'data' => $muebles,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'pages' => $paginas
        ]
    ]);

} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    responder(500, [
        'error' => [
            'code' => 'DATABASE_ERROR',
            'message' => 'No se pudo completar la operación'
        ]
    ]);
}