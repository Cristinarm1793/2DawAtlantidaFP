<?php

require_once "includes/sesiones.php";
require_once "includes/conexion.php";

$mensaje = "";

if (sesionIniciada()) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"] ?? "");
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM clientes WHERE usuario = ?";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {

        $cliente = $resultado->fetch_assoc();

        if (password_verify($password, $cliente["password"])) {

            session_regenerate_id(true);

            $_SESSION["usuario_id"] = $cliente["id"];
            $_SESSION["nombre"] = $cliente["nombre"];
            $_SESSION["tipo"] = $cliente["tipo"];

            header("Location: index.php");
            exit;
        }
    }

    $mensaje = "Usuario o contraseña incorrectos.";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceder | Club Waterpolo Atlántida</title>
    <link rel="icon" href="img/club/logo.png">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <?php require_once "includes/menu.php"; ?>

    <main>

        <div class="login">

            <img src="img/club/logo.png" alt="Logo Atlántida">

            <h2>Área privada</h2>

            <p>Accede a tu cuenta del Club Waterpolo Atlántida.</p>

            <?php if ($mensaje != "") { ?>

                <p class="error">
                    <?= htmlspecialchars($mensaje) ?>
                </p>

            <?php } ?>

            <form method="POST">

                <label for="usuario">Usuario</label>

                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    required>

                <label for="password">Contraseña</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required>

                <button type="submit">Iniciar sesión</button>

            </form>

        </div>

    </main>

</body>

</html>