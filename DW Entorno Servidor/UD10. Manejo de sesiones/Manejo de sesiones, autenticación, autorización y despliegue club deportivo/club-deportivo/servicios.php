<?php

require_once "includes/sesiones.php";
require_once "includes/conexion.php";

$servicios = $db->query(
    "SELECT * FROM servicios ORDER BY categoria, nombre"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios | Atlántida</title>
    <link rel="icon" href="img/club/logo.png">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <?php require_once "includes/menu.php"; ?>

    <main>

        <h2>Nuestros servicios</h2>

        <p>Descubre las actividades del Club Waterpolo Atlántida.</p>

        <?php if ($servicios->num_rows == 0) { ?>

            <p>No hay servicios disponibles.</p>

        <?php } ?>

        <div class="tarjetas">

            <?php while ($servicio = $servicios->fetch_assoc()) { ?>

                <article class="tarjeta">

                    <div class="contenido">

                        <span class="categoria">
                            <?= htmlspecialchars($servicio["categoria"] ?? "") ?>
                        </span>

                        <h3><?= htmlspecialchars($servicio["nombre"]) ?></h3>

                        <p><?= htmlspecialchars($servicio["descripcion"] ?? "") ?></p>

                        <p>
                            <strong>Duración:</strong>
                            <?= $servicio["duracion"] ?> minutos
                        </p>

                        <p class="precio">
                            <?= number_format($servicio["precio"], 2, ",", ".") ?> €
                        </p>

                    </div>

                </article>

            <?php } ?>

        </div>

    </main>

</body>

</html>