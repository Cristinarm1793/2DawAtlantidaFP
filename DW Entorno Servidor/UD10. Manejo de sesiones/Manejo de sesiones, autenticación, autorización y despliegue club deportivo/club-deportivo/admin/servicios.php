<?php

require_once "../includes/sesiones.php";
require_once "../includes/conexion.php";

exigirAdmin();

$mensaje = "";
$editar = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $accion = $_POST["accion"] ?? "";

    try {

        if ($accion == "crear" || $accion == "modificar") {

            $nombre = trim($_POST["nombre"]);
            $descripcion = trim($_POST["descripcion"]);
            $duracion = (int) $_POST["duracion"];
            $precio = (float) $_POST["precio"];
            $categoria = trim($_POST["categoria"]);

            if ($nombre == "" || $duracion <= 0 || $duracion > 180 || $precio < 0) {

                $mensaje = "Comprueba los datos del servicio.";
            } elseif ($accion == "crear") {

                $sql = "INSERT INTO servicios
                        (nombre, descripcion, duracion, precio, categoria)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $db->prepare($sql);

                $stmt->bind_param(
                    "ssids",
                    $nombre,
                    $descripcion,
                    $duracion,
                    $precio,
                    $categoria
                );

                $stmt->execute();

                $mensaje = "Servicio creado correctamente.";
            } else {

                $id = (int) $_POST["id"];

                $sql = "UPDATE servicios
                        SET nombre = ?, descripcion = ?, duracion = ?,
                        precio = ?, categoria = ?
                        WHERE id = ?";

                $stmt = $db->prepare($sql);

                $stmt->bind_param(
                    "ssidsi",
                    $nombre,
                    $descripcion,
                    $duracion,
                    $precio,
                    $categoria,
                    $id
                );

                $stmt->execute();

                $mensaje = "Servicio modificado correctamente.";
            }
        } elseif ($accion == "eliminar") {

            $id = (int) $_POST["id"];

            $stmt = $db->prepare("DELETE FROM servicios WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $mensaje = "Servicio eliminado correctamente.";
        }
    } catch (mysqli_sql_exception $e) {

        $mensaje = "No se ha podido realizar la operación.";
    }
}

if (isset($_GET["editar"])) {

    $id = (int) $_GET["editar"];

    $stmt = $db->prepare("SELECT * FROM servicios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editar = $stmt->get_result()->fetch_assoc();
}

$servicios = $db->query("SELECT * FROM servicios ORDER BY nombre");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de servicios | Atlántida</title>
    <link rel="icon" href="../img/club/logo.png">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <?php require_once "../includes/menu.php"; ?>

    <main>

        <h2>Gestión de servicios</h2>

        <?php if ($mensaje != "") { ?>

            <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>

        <?php } ?>

        <section class="panel">

            <h3><?= $editar ? "Modificar servicio" : "Nuevo servicio" ?></h3>

            <form method="POST" action="servicios.php">

                <input
                    type="hidden"
                    name="accion"
                    value="<?= $editar ? "modificar" : "crear" ?>">

                <?php if ($editar) { ?>

                    <input type="hidden" name="id" value="<?= $editar["id"] ?>">

                <?php } ?>

                <label for="nombre">Nombre</label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    maxlength="100"
                    value="<?= htmlspecialchars($editar["nombre"] ?? "") ?>"
                    required>

                <label for="descripcion">Descripción</label>

                <textarea
                    id="descripcion"
                    name="descripcion"
                    required><?= htmlspecialchars($editar["descripcion"] ?? "") ?></textarea>

                <label for="duracion">Duración en minutos</label>

                <input
                    type="number"
                    id="duracion"
                    name="duracion"
                    min="1"
                    max="180"
                    value="<?= $editar["duracion"] ?? "" ?>"
                    required>

                <label for="precio">Precio</label>

                <input
                    type="number"
                    id="precio"
                    name="precio"
                    min="0"
                    step="0.01"
                    value="<?= $editar["precio"] ?? "" ?>"
                    required>

                <label for="categoria">Categoría</label>

                <input
                    type="text"
                    id="categoria"
                    name="categoria"
                    maxlength="50"
                    value="<?= htmlspecialchars($editar["categoria"] ?? "") ?>"
                    required>

                <button type="submit">
                    <?= $editar ? "Guardar cambios" : "Crear servicio" ?>
                </button>

                <?php if ($editar) { ?>

                    <a href="servicios.php">Cancelar modificación</a>

                <?php } ?>

            </form>

        </section>

        <section>

            <h3>Listado de servicios</h3>

            <div class="tabla-responsive">

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Duración</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($servicio = $servicios->fetch_assoc()) { ?>

                            <tr>

                                <td><?= $servicio["id"] ?></td>

                                <td><?= htmlspecialchars($servicio["nombre"]) ?></td>

                                <td><?= htmlspecialchars($servicio["categoria"] ?? "") ?></td>

                                <td><?= $servicio["duracion"] ?> min</td>

                                <td><?= number_format($servicio["precio"], 2, ",", ".") ?> €</td>

                                <td>

                                    <a href="?editar=<?= $servicio["id"] ?>">
                                        Modificar
                                    </a>

                                    <form
                                        method="POST"
                                        action="servicios.php"
                                        onsubmit="return confirm('¿Eliminar este servicio y sus citas asociadas?')">

                                        <input type="hidden" name="accion" value="eliminar">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $servicio["id"] ?>">

                                        <button type="submit" class="eliminar">
                                            Eliminar
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</body>

</html>