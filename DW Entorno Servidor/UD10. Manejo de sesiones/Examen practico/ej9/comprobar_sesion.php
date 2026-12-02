<?php
// Caducidad por inactividad

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$tiempoMaximo = 10 * 60; //10min
$ultimoAcceso = $_SESSION['ultimo_aceso'] ?? time();

if (time() - $ultimoAcceso > $tiempoMaximo) {

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parametros = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $parametros['path'],
            $parametros['domain'],
            $parametros['secure'],
            $parametros['httponly']
        );
    }

    session_destroy();
    header('Location: login.php?expirada=1');
    exit;
}

$_SESSION['ultimo_acceso'] = time();
