<?php

require_once "../includes/sesiones.php";
require_once "../includes/conexion.php";

exigirSocio();

$id = $_SESSION["usuario_id"];
$mensaje = "";

$stmt = $db->prepare(
    "SELECT * FROM clientes WHERE id = ? AND tipo = 'socio'"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$socio = $stmt->get_result()->fetch_assoc();

if (!$socio) {
    header("Location: ../logout.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $telefono = trim($_POST["telefono"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmar = $_POST["confirmar"] ?? "";
    $foto = $socio["foto"];
    $hash = $socio["password"];
    $valido = true;

    if ($password != "") {

        if ($password != $confirmar) {

            $mensaje = "Las contraseñas no coinciden.";
            $valido = false;
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);
        }
    }

    if (
        $valido &&
        isset($_FILES["foto"]) &&
        $_FILES["foto"]["error"] != UPLOAD_ERR_NO_FILE
    ) {

        $archivo = $_FILES["foto"];

        if (
            $archivo["error"] == UPLOAD_ERR_OK &&
            $archivo["size"] <= 5000000
        ) {

            $tipo = mime_content_type($archivo["tmp_name"]);

            $extensiones = [
                "image/jpeg" => "jpg",
                "image/png" => "png"
            ];

            if (isset($extensiones[$tipo])) {

                $nombreFoto = uniqid("socio_") . "." . $extensiones[$tipo];

                if (move_uploaded_file(
                    $archivo["tmp_name"],
                    "../img/socios/" . $nombreFoto
                )) {

                    $foto = $nombreFoto;
                } else {

                    $mensaje = "No se ha podido guardar la fotografía.";
                    $valido = false;
                }
            } else {

                $mensaje = "La fotografía debe ser JPG o PNG.";
                $valido = false;
            }
        } else {

            $mensaje = "La fotografía no puede superar los 5 MB.";
            $valido = false;
        }
    }

    if ($valido) {

        $sql = "UPDATE clientes
                SET telefono = ?, password = ?, foto = ?
                WHERE id = ? AND tipo = 'socio'";

        $stmt = $db->prepare($sql);
        $stmt->bind_param("sssi", $telefono, $hash, $foto, $id);
        $stmt->execute();

        $mensaje = "Datos personales actualizados correctamente.";

        $stmt = $db->prepare(
            "SELECT * FROM clientes WHERE id = ? AND tipo = 'socio'"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $socio = $stmt->get_result()->fetch_assoc();
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis datos personales | Atlántida</title>
    <link rel="icon" href="../img/club/logo.png">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <?php require_once "../includes/menu.php"; ?>

    <main>

        <h2>Mis datos personales</h2>

        <section class="panel perfil">

            <?php if (!empty($socio["foto"])) { ?>

                <img
                    class="foto-perfil"
                    src="../img/socios/<?= htmlspecialchars($socio["foto"]) ?>"
                    alt="Fotografía del socio">
            <?php } ?>

            <h3><?= htmlspecialchars($socio["nombre"]) ?></h3>

            <?php if ($mensaje != "") { ?>

                <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>

            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <label for="dni">DNI</label>

                <input
                    type="text"
                    id="dni"
                    value="<?= htmlspecialchars($socio["dni"] ?? "") ?>"
                    readonly>

                <label for="nombre">Nombre completo</label>

                <input
                    type="text"
                    id="nombre"
                    value="<?= htmlspecialchars($socio["nombre"]) ?>"
                    readonly>

                <label for="usuario">Usuario</label>

                <input
                    type="text"
                    id="usuario"
                    value="<?= htmlspecialchars($socio["usuario"]) ?>"
                    readonly>

                <label for="telefono">Teléfono</label>

                <input
                    type="tel"
                    id="telefono"
                    name="telefono"
                    maxlength="20"
                    value="<?= htmlspecialchars($socio["telefono"] ?? "") ?>">

                <label for="password">Nueva contraseña</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Dejar vacío para conservar la contraseña">

                <label for="confirmar">Confirmar nueva contraseña</label>

                <input
                    type="password"
                    id="confirmar"
                    name="confirmar">

                <label for="foto">Cambiar fotografía</label>

                <input
                    type="file"
                    id="foto"
                    name="foto"
                    accept="image/jpeg,image/png">

                <button type="submit">Guardar cambios</button>

            </form>

        </section>

    </main>

</body>

</html>