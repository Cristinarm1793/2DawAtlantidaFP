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

            $cliente_id = (int) $_POST["cliente_id"];
            $servicio_id = (int) $_POST["servicio_id"];
            $fecha = $_POST["fecha"];
            $hora = $_POST["hora"];

            $stmt = $db->prepare(
                "SELECT id FROM clientes WHERE id = ? AND tipo = 'socio'"
            );

            $stmt->bind_param("i", $cliente_id);
            $stmt->execute();

            $socioValido = $stmt->get_result()->num_rows == 1;

            if (!$socioValido || strtotime($fecha . " " . $hora) <= time()) {

                $mensaje = "Selecciona un socio y una fecha futura.";
            } elseif ($accion == "crear") {

                $sql = "INSERT INTO citas
                        (cliente_id, servicio_id, fecha, hora)
                        VALUES (?, ?, ?, ?)";

                $stmt = $db->prepare($sql);
                $stmt->bind_param("iiss", $cliente_id, $servicio_id, $fecha, $hora);
                $stmt->execute();

                $mensaje = "Cita creada correctamente.";
            } else {

                $id = (int) $_POST["id"];

                $sql = "UPDATE citas
                        SET cliente_id = ?, servicio_id = ?, fecha = ?, hora = ?
                        WHERE id = ?";

                $stmt = $db->prepare($sql);
                $stmt->bind_param("iissi", $cliente_id, $servicio_id, $fecha, $hora, $id);
                $stmt->execute();

                $mensaje = "Cita modificada correctamente.";
            }
        } elseif ($accion == "eliminar") {

            $id = (int) $_POST["id"];

            $stmt = $db->prepare("DELETE FROM citas WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            $mensaje = "Cita eliminada correctamente.";
        }
    } catch (mysqli_sql_exception $e) {

        $mensaje = "No se ha podido realizar la operación.";
    }
}

if (isset($_GET["editar"])) {

    $id = (int) $_GET["editar"];

    $stmt = $db->prepare("SELECT * FROM citas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editar = $stmt->get_result()->fetch_assoc();
}

$socios = $db->query(
    "SELECT id, nombre FROM clientes
     WHERE tipo = 'socio'
     ORDER BY nombre"
);

$servicios = $db->query(
    "SELECT id, nombre FROM servicios ORDER BY nombre"
);

$citas = $db->query(
    "SELECT citas.*, clientes.nombre AS socio,
     servicios.nombre AS servicio
     FROM citas
     INNER JOIN clientes ON citas.cliente_id = clientes.id
     INNER JOIN servicios ON citas.servicio_id = servicios.id
     ORDER BY citas.fecha, citas.hora"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de citas | Atlántida</title>
    <link rel="icon" href="../img/club/logo.png">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <?php require_once "../includes/menu.php"; ?>

    <main>

        <h2>Gestión de citas</h2>

        <?php if ($mensaje != "") { ?>

            <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>

        <?php } ?>

        <section class="panel">

            <h3><?= $editar ? "Modificar cita" : "Nueva cita" ?></h3>

            <form method="POST" action="citas.php">

                <input type="hidden" name="accion"
                    value="<?= $editar ? "modificar" : "crear" ?>">

                <?php if ($editar) { ?>

                    <input type="hidden" name="id" value="<?= $editar["id"] ?>">

                <?php } ?>

                <label for="cliente_id">Socio</label>

                <select id="cliente_id" name="cliente_id" required>

                    <option value="">Selecciona un socio</option>

                    <?php while ($socio = $socios->fetch_assoc()) { ?>

                        <option
                            value="<?= $socio["id"] ?>"
                            <?= ($editar["cliente_id"] ?? "") == $socio["id"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($socio["nombre"]) ?>
                        </option>

                    <?php } ?>

                </select>

                <label for="servicio_id">Servicio</label>
                <select id="servicio_id" name="servicio_id" required>

                    <option value="">Selecciona un servicio</option>

                    <?php while ($servicio = $servicios->fetch_assoc()) { ?>

                        <option
                            value="<?= $servicio["id"] ?>"
                            <?= ($editar["servicio_id"] ?? "") == $servicio["id"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($servicio["nombre"]) ?>
                        </option>

                    <?php } ?>

                </select>

                <label for="fecha">Fecha</label>
                <input type="date" id="fecha" name="fecha" min="<?= date("Y-m-d") ?>" value="<?= $editar["fecha"] ?? "" ?>" required>
                <label for="hora">Hora</label>
                <input type="time" id="hora" name="hora" value="<?= isset($editar["hora"]) ? substr($editar["hora"], 0, 5) : "" ?>" required>
                <button type="submit"><?= $editar ? "Guardar cambios" : "Crear cita" ?></button>

                <?php if ($editar) { ?>

                    <a href="citas.php">Cancelar modificación</a>

                <?php } ?>

            </form>

        </section>

        <section>

            <h3>Listado de citas</h3>

            <div class="tabla-responsive">

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Socio</th>
                            <th>Servicio</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($cita = $citas->fetch_assoc()) { ?>

                            <tr>
                                <td><?= $cita["id"] ?></td>
                                <td><?= htmlspecialchars($cita["socio"]) ?></td>
                                <td><?= htmlspecialchars($cita["servicio"]) ?></td>
                                <td><?= date("d/m/Y", strtotime($cita["fecha"])) ?></td>
                                <td><?= substr($cita["hora"], 0, 5) ?></td>

                                <td>
                                    <a href="?editar=<?= $cita["id"] ?>">Modificar</a>

                                    <form method="POST" action="citas.php" onsubmit="return confirm('¿Quieres eliminar esta cita?')">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?= $cita["id"] ?>">
                                        <button type="submit" class="eliminar">Eliminar</button>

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