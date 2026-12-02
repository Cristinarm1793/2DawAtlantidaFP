<?php

session_start();

require_once "includes/conexion.php";

$mensaje = "";


if (
    isset($_POST["registrar"]) &&
    !isset($_SESSION["usuario_id"])
) {

    $login = trim($_POST["login"]);
    $nombre = trim($_POST["nombre"]);
    $password = $_POST["password"];
    $tipo = $_POST["tipo"];

    if ($login == "" || $nombre == "" || $password == "") {

        $mensaje = "Debes rellenar todos los campos.";
    } elseif ($tipo != "normal" && $tipo != "socio") {

        $mensaje = "Tipo de usuario no permitido.";
    } else {

        $sql = "SELECT id FROM usuarios WHERE login = ?";

        $stmt = $db->prepare($sql);
        $stmt->bind_param("s", $login);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $mensaje = "Ese nombre de usuario ya existe.";
        } else {

            $password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO usuarios
                    (login, nombre, password, tipo)
                    VALUES (?, ?, ?, ?)";

            $stmt = $db->prepare($sql);

            $stmt->bind_param(
                "ssss",
                $login,
                $nombre,
                $password,
                $tipo
            );

            $stmt->execute();

            $mensaje = "Usuario registrado correctamente.";
        }
    }
}

if (
    isset($_POST["modificar"]) &&
    isset($_SESSION["usuario_id"]) &&
    $_SESSION["tipo"] != "admin"
) {

    $id = $_SESSION["usuario_id"];
    $login = trim($_POST["login"]);
    $nombre = trim($_POST["nombre"]);
    $password = $_POST["password"];

    $sql = "SELECT id FROM usuarios
            WHERE login = ? AND id != ?";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("si", $login, $id);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($login == "" || $nombre == "") {

        $mensaje = "Debes rellenar el login y el nombre.";
    } elseif ($resultado->num_rows > 0) {

        $mensaje = "Ese nombre de usuario ya existe.";
    } else {

        if ($password != "") {

            $password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "UPDATE usuarios
                    SET login = ?, nombre = ?, password = ?
                    WHERE id = ?";

            $stmt = $db->prepare($sql);

            $stmt->bind_param(
                "sssi",
                $login,
                $nombre,
                $password,
                $id
            );
        } else {

            $sql = "UPDATE usuarios
                    SET login = ?, nombre = ?
                    WHERE id = ?";

            $stmt = $db->prepare($sql);

            $stmt->bind_param(
                "ssi",
                $login,
                $nombre,
                $id
            );
        }

        $stmt->execute();

        $_SESSION["login"] = $login;
        $_SESSION["nombre"] = $nombre;

        $mensaje = "Datos modificados correctamente.";
    }
}

if (
    isset($_POST["eliminar"]) &&
    isset($_SESSION["usuario_id"]) &&
    $_SESSION["tipo"] == "admin"
) {

    $id = (int) $_POST["id"];

    $sql = "DELETE FROM usuarios
            WHERE id = ? AND tipo != 'admin'";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {

        $mensaje = "Usuario eliminado correctamente.";
    } else {

        $mensaje = "No se ha podido eliminar el usuario.";
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Gestión de usuarios</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <?php require_once "includes/menu.php"; ?>

    <main>

        <h2>Gestión de usuarios</h2>

        <p><?php echo htmlspecialchars($mensaje); ?></p>

        <?php if (!isset($_SESSION["usuario_id"])) { ?>

            <h3>Registro de usuario</h3>

            <form method="POST">

                <label>Nombre de usuario:</label>
                <input type="text" name="login" required>

                <br><br>

                <label>Nombre completo:</label>
                <input type="text" name="nombre" required>

                <br><br>

                <label>Contraseña:</label>
                <input type="password" name="password" required>

                <br><br>

                <label>Tipo de usuario:</label>

                <select name="tipo">
                    <option value="normal">Normal</option>
                    <option value="socio">Socio</option>
                </select>

                <br><br>

                <button type="submit" name="registrar">
                    Registrarse
                </button>

            </form>

        <?php } elseif ($_SESSION["tipo"] == "admin") { ?>

            <h3>Listado de usuarios</h3>

            <table border="1">

                <tr>
                    <th>ID</th>
                    <th>Login</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>

                <?php

                $sql = "SELECT id, login, nombre, tipo
                        FROM usuarios";

                $resultado = $db->query($sql);

                while ($usuario = $resultado->fetch_assoc()) {

                ?>

                    <tr>

                        <td>
                            <?= $usuario["id"] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($usuario["login"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($usuario["nombre"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($usuario["tipo"]) ?>
                        </td>

                        <td>

                            <?php if ($usuario["tipo"] != "admin") { ?>

                                <form method="POST">

                                    <input type="hidden"
                                        name="id"
                                        value="<?= $usuario["id"] ?>">

                                    <button type="submit"
                                        name="eliminar">
                                        Eliminar
                                    </button>

                                </form>

                            <?php } else { ?>

                                Administrador

                            <?php } ?>

                        </td>

                    </tr>

                <?php } ?>

            </table>

        <?php } else { ?>

            <h3>Mis datos personales</h3>

            <form method="POST">

                <label>Nombre de usuario:</label>

                <input type="text"
                    name="login"
                    value="<?= htmlspecialchars($_SESSION["login"]) ?>"
                    required>

                <br><br>

                <label>Nombre completo:</label>

                <input type="text"
                    name="nombre"
                    value="<?= htmlspecialchars($_SESSION["nombre"]) ?>"
                    required>

                <br><br>

                <label>Nueva contraseña:</label>

                <input type="password"
                    name="password"
                    placeholder="Dejar vacío para conservarla">

                <br><br>

                <label>Tipo de usuario:</label>

                <input type="text"
                    value="<?= htmlspecialchars($_SESSION["tipo"]) ?>"
                    readonly>

                <br><br>

                <button type="submit" name="modificar">
                    Guardar cambios
                </button>

            </form>

        <?php } ?>

    </main>

</body>

</html>