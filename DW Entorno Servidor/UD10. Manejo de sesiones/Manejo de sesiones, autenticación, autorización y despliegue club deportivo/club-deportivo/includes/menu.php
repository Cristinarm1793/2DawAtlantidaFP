<?php
$ruta = "/club-deportivo/";
?>

<header>
    <div class="identidad">

        <img src="<?= $ruta ?>img/club/logo.png" alt="Logo Atlántida">
        <div>
            <h1>Club Waterpolo Atlántida</h1>
            <p>Pasión por el agua, fuerza de equipo.</p>
        </div>
    </div>
</header>

<nav>
    <a href="<?= $ruta ?>index.php">Inicio</a>

    <?php if (esAdmin()) { ?>

        <a href="<?= $ruta ?>admin/socios.php">Socios</a>
        <a href="<?= $ruta ?>admin/servicios.php">Servicios</a>
        <a href="<?= $ruta ?>admin/noticias.php">Noticias</a>
        <a href="<?= $ruta ?>admin/citas.php">Citas</a>
        <a href="<?= $ruta ?>testimonios.php">Testimonios</a>

    <?php } else { ?>

        <a href="<?= $ruta ?>servicios.php">Servicios</a>
        <a href="<?= $ruta ?>testimonios.php">Testimonios</a>

        <?php if (esSocio()) { ?>
            <a href="<?= $ruta ?>noticias.php">Noticias</a>
            <a href="<?= $ruta ?>socio/mis_datos.php">Mis datos personales</a>
            <a href="<?= $ruta ?>socio/mis_citas.php">Mis citas</a>
        <?php } ?>

    <?php } ?>

    <?php if (sesionIniciada()) { ?>

        <a class="acceso" href="<?= $ruta ?>logout.php">
            Cerrar sesión de <?= htmlspecialchars($_SESSION["nombre"]) ?>
        </a>

    <?php } else { ?>

        <a class="acceso" href="<?= $ruta ?>login.php">Acceder</a>

    <?php } ?>
</nav>