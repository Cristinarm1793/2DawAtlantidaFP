<?php

require_once "../includes/sesiones.php";
require_once "../includes/conexion.php";

exigirAdmin();

$mensaje = "";
$editar = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $accion = $_POST["accion"] ?? "";

    try {

        if ($accion == "crear") {

            $dni = trim($_POST["dni"]);
            $nombre = trim($_POST["nombre"]);
            $usuario = trim($_POST["usuario"]);
            $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
            $telefono = trim($_POST["telefono"]);

            $sql = "INSERT INTO clientes
                    (dni, nombre, usuario, password, telefono, tipo)
                    VALUES (?, ?, ?, ?, ?, 'socio')";

            $stmt = $db->prepare($sql);

            $stmt->bind_param(
                "sssss",
                $dni,
                $nombre,
                $usuario,
                $password,
                $telefono
            );

            $stmt->execute();

            $mensaje = "Socio creado correctamente.";
        } elseif ($accion == "modificar") {

            $id = (int) $_POST["id"];
            $dni = trim($_POST["dni"]);
            $nombre = trim($_POST["nombre"]);
            $usuario = trim($_POST["usuario"]);
            $telefono = trim($_POST["telefono"]);

            $sql = "UPDATE clientes
                    SET dni = ?, nombre = ?, usuario = ?, telefono = ?
                    WHERE id = ? AND tipo = 'socio'";

            $stmt = $db->prepare($sql);

            $stmt->bind_param(
                "ssssi",
                $dni,
                $nombre,
                $usuario,
                $telefono,
                $id
            );

            $stmt->execute();

            $mensaje = "Socio modificado correctamente.";
        } elseif ($accion == "eliminar") {

            $id = (int) $_POST["id"];

            $sql = "DELETE FROM clientes
                    WHERE id = ? AND tipo = 'socio'";

            $stmt = $db->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $mensaje = "Socio eliminado correctamente.";
        }
    } catch (mysqli_sql_exception $e) {

        $mensaje = "No se ha podido realizar la operación. Comprueba los datos.";
    }
}

if (isset($_GET["editar"])) {

    $id = (int) $_GET["editar"];

    $sql = "SELECT * FROM clientes
            WHERE id = ? AND tipo = 'socio'";

    $stmt = $db->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editar = $stmt->get_result()->fetch_assoc();
}

$socios = $db->query(
    "SELECT * FROM clientes
     WHERE tipo = 'socio'
     ORDER BY nombre"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de socios | Atlántida</title>
    <link rel="icon" href="../img/club/logo.png">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <?php require_once "../includes/menu.php"; ?>

    <main>

        <h2>Gestión de socios</h2>

        <?php if ($mensaje != "") { ?>

            <p><?= htmlspecialchars($mensaje) ?></p>

        <?php } ?>

        <section>

            <h3>
                <?= $editar ? "Modificar socio" : "Nuevo socio" ?>
            </h3>

            <form method="POST" action="socios.php">

                <input
                    type="hidden"
                    name="accion"
                    value="<?= $editar ? "modificar" : "crear" ?>">

                <?php if ($editar) { ?>

                    <input
                        type="hidden"
                        name="id"
                        value="<?= $editar["id"] ?>">

                <?php } ?>

                <label for="dni">DNI</label>

                <input
                    type="text"
                    id="dni"
                    name="dni"
                    maxlength="9"
                    pattern="[0-9]{8}[A-Za-z]"
                    value="<?= htmlspecialchars($editar["dni"] ?? "") ?>"
                    required>

                <label for="nombre">Nombre completo</label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    maxlength="100"
                    value="<?= htmlspecialchars($editar["nombre"] ?? "") ?>"
                    required>

                <label for="usuario">Usuario</label>

                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    maxlength="50"
                    value="<?= htmlspecialchars($editar["usuario"] ?? "") ?>"
                    required>

                <?php if (!$editar) { ?>

                    <label for="password">Contraseña</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required>

                <?php } ?>

                <label for="telefono">Teléfono</label>

                <input
                    type="tel"
                    id="telefono"
                    name="telefono"
                    maxlength="20"
                    value="<?= htmlspecialchars($editar["telefono"] ?? "") ?>">

                <button type="submit">

                    <?= $editar ? "Guardar cambios" : "Crear socio" ?>

                </button>

                <?php if ($editar) { ?>

                    <a href="socios.php">Cancelar modificación</a>

                <?php } ?>

            </form>

        </section>

        <section>

            <h3>Listado de socios</h3>

            <?php if ($socios->num_rows == 0) { ?>

                <p>No hay socios registrados.</p>

            <?php } else { ?>

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>DNI</th>
                            <th>Nombre</th>
                            <th>Usuario</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($socio = $socios->fetch_assoc()) { ?>

                            <tr>

                                <td><?= $socio["id"] ?></td>
                                <td><?= htmlspecialchars($socio["dni"] ?? "") ?></td>
                                <td><?= htmlspecialchars($socio["nombre"]) ?></td>
                                <td><?= htmlspecialchars($socio["usuario"]) ?></td>
                                <td><?= htmlspecialchars($socio["telefono"] ?? "") ?></td>

                                <td>

                                    <a href="?editar=<?= $socio["id"] ?>">Modificar</a>

                                    <form method="POST" action="socios.php" onsubmit="return confirm('¿Quieres eliminar este socio?')">

                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?= $socio["id"] ?>">
                                        <button type="submit" class="eliminar">
                                            Eliminar
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>
                </table>

            <?php } ?>

        </section>
    </main>
</body>

</html>