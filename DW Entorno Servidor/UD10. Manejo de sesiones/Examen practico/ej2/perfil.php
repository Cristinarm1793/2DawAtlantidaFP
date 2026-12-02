<?php
// Leer con valor alternativo

session_start();

$usuario = $_SESSION['usuario'] ?? 'Invitado';

//echo "Usuario: " . htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8');

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil</title>
</head>

<body>
    <p> Usuario: <?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?></p>
</body>

</html>