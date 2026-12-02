<?php
//Login simulado

session_start();

$hayError = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar session</title>
</head>

<body>
    Iniciar session
    <?php if ($hayError): ?>
        <p>Error login</p>
    <?php endif; ?>

    <form action="procesar_login.php" method="POST">
        <label for="">Usuaro</label>
        <label type="text" name="usuario" require></label>
        <label for="">Clave</label>
        <input type="password" name="clave" require>
        <button type="submit">Enviar</button>
    </form>
</body>

</html>