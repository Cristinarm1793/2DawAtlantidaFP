<?php

require_once "includes/sesiones.php";
require_once "includes/conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && esSocio()) {

    $contenido = trim($_POST["contenido"] ?? "");
    $cliente_id = $_SESSION["usuario_id"];

    if ($contenido != "") {

        $sql = "INSERT INTO testimonios (cliente_id, contenido)
                VALUES (?, ?)";

        $stmt = $db->prepare($sql);
        $stmt->bind_param("is", $cliente_id, $contenido);
        $stmt->execute();

        header("Location: testimonios.php");
        exit;
    } else {

        $mensaje = "Debes escribir un testimonio.";
    }
}

$testimonios = $db->query(
    "SELECT testimonios.*, clientes.nombre
     FROM testimonios
     INNER JOIN clientes
     ON testimonios.cliente_id = clientes.id
     ORDER BY testimonios.fecha DESC"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonios | Atlántida</title>
    <link rel="icon" href="img/club/logo.png">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <?php require_once "includes/menu.php"; ?>

    <main>

        <h2>Testimonios de nuestros socios</h2>

        <?php if (esSocio()) { ?>

            <section class="panel">

                <h3>Comparte tu experiencia</h3>

                <?php if ($mensaje != "") { ?>

                    <p class="error"><?= htmlspecialchars($mensaje) ?></p>

                <?php } ?>

                <form method="POST">

                    <label for="contenido">Tu testimonio</label>

                    <textarea
                        id="contenido"
                        name="contenido"
                        maxlength="2000"
                        required></textarea>

                    <button type="submit">Publicar testimonio</button>

                </form>

            </section>

        <?php } ?>

        <?php if ($testimonios->num_rows == 0) { ?>

            <p>Todavía no hay testimonios disponibles.</p>

        <?php } ?>

        <div class="tarjetas">

            <?php while ($testimonio = $testimonios->fetch_assoc()) { ?>

                <article class="tarjeta">

                    <div class="contenido">

                        <h3><?= htmlspecialchars($testimonio["nombre"]) ?></h3>

                        <p>«<?= htmlspecialchars($testimonio["contenido"]) ?>»</p>

                        <span class="fecha">
                            <?= date("d/m/Y", strtotime($testimonio["fecha"])) ?>
                        </span>

                    </div>

                </article>

            <?php } ?>

        </div>

    </main>

</body>

</html>