<?php

session_start();

$_SESSION['visitas'] = ($_SESSION['visitas'] ?? 0) + 1;

$nombre = $_SESSION['nombre'] ?? 'Desconocido';
$temasPermitidos = ['claro', 'oscuro'];
$temaRecibido = $_GET['tema'] ?? null;

if (in_array($temaRecibido, $temasPermitidos, true)) {
    $_SESSION['tema'] = $temaRecibido;
}

$temaActual = $_SESSION['tema'] ?? 'claro';

?>

<h1>Zona privada</h1>

<p>Nombre: <?= htmlspecialchars($nombre) ?></p>
<p>Visitas: <?= $_SESSION['visitas'] ?></p>
<p>Tema actual: <?= htmlspecialchars($temaActual) ?></p>
<a href="?tema=claro">Tema claro</a>
<a href="?tema=oscuro">Tema oscuro</a>
<a href="logout.php">Cerrar sesión</a>