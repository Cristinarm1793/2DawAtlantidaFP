<?php

require_once "includes/sesiones.php";
require_once "includes/conexion.php";

$noticias = $db->query(
    "SELECT * FROM noticias
     ORDER BY fecha DESC, id DESC
     LIMIT 3"
);

$testimonio = $db->query(
    "SELECT testimonios.contenido, clientes.nombre
     FROM testimonios
     INNER JOIN clientes
     ON testimonios.cliente_id = clientes.id
     ORDER BY RAND()
     LIMIT 1"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Waterpolo Atlántida</title>
    <link rel="icon" href="img/club/logo.png">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <?php require_once "includes/menu.php"; ?>

    <main>

        <div class="portada">

            <h2>Bienvenido a Atlántida</h2>

            <p>Disfruta del waterpolo con nosotros.</p>

            <a class="boton" href="servicios.php">Nuestros servicios</a>

        </div>

        <section class="presentacion">

            <p>
                Somos un club deportivo dedicado al waterpolo.
                Ofrecemos actividades y entrenamientos para todos los niveles,
                fomentando el deporte y el trabajo en equipo.
            </p>

        </section>

        <section>

            <h2>Últimas noticias</h2>

            <?php if ($noticias->num_rows == 0) { ?>
                <p>No hay noticias disponibles.</p>
            <?php } ?>

            <div class="tarjetas">

                <?php while ($noticia = $noticias->fetch_assoc()) { ?>

                    <article class="tarjeta">

                        <?php if (!empty($noticia["imagen"])) { ?>

                            <img src="img/noticias/<?= htmlspecialchars($noticia["imagen"]) ?>"
                                alt="<?= htmlspecialchars($noticia["titulo"]) ?>">

                        <?php } ?>

                        <div class="contenido">

                            <span class="fecha">
                                <?= date("d/m/Y", strtotime($noticia["fecha"])) ?>
                            </span>

                            <h3><?= htmlspecialchars($noticia["titulo"]) ?></h3>

                            <p><?= htmlspecialchars($noticia["contenido"]) ?></p>

                        </div>

                    </article>

                <?php } ?>

            </div>

        </section>

        <section class="testimonio">

            <h2>Testimonios</h2>

            <?php if ($fila = $testimonio->fetch_assoc()) { ?>

                <blockquote>

                    <p>«<?= htmlspecialchars($fila["contenido"]) ?>»</p>

                    <strong><?= htmlspecialchars($fila["nombre"]) ?></strong>

                </blockquote>

            <?php } else { ?>

                <p>Todavía no hay testimonios disponibles.</p>

            <?php } ?>

        </section>

    </main>

</body>

</html>