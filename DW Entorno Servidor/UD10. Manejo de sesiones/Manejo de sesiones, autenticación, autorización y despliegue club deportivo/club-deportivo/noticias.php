<?php

require_once "../includes/sesiones.php";
require_once "../includes/conexion.php";

exigirAdmin();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = trim($_POST["titulo"]);
    $contenido = trim($_POST["contenido"]);
    $fecha = $_POST["fecha"];
    $imagen = null;
    $valido = true;

    if ($_FILES["imagen"]["error"] != UPLOAD_ERR_NO_FILE) {

        $archivo = $_FILES["imagen"];

        if ($archivo["error"] == UPLOAD_ERR_OK && $archivo["size"] <= 5000000) {

            $tipo = mime_content_type($archivo["tmp_name"]);

            $extensiones = [
                "image/jpeg" => "jpg",
                "image/png" => "png"
            ];

            if (isset($extensiones[$tipo])) {

                $imagen = uniqid("noticia_") . "." . $extensiones[$tipo];

                $valido = move_uploaded_file(
                    $archivo["tmp_name"],
                    "../img/noticias/" . $imagen
                );
            } else {

                $valido = false;
            }
        } else {

            $valido = false;
        }
    }

    if (!$valido) {

        $mensaje = "La imagen debe ser JPG o PNG y no superar los 5 MB.";
    } elseif ($titulo == "" || $contenido == "" || $fecha == "") {

        $mensaje = "Completa los campos obligatorios.";
    } else {

        $sql = "INSERT INTO noticias
                (titulo, contenido, imagen, fecha)
                VALUES (?, ?, ?, ?)";

        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssss", $titulo, $contenido, $imagen, $fecha);
        $stmt->execute();

        header("Location: noticias.php");
        exit;
    }
}

$limite = 4;

$resultado = $db->query("SELECT COUNT(*) AS total FROM noticias");
$total = $resultado->fetch_assoc()["total"];

$totalPaginas = max(1, ceil($total / $limite));
$pagina = max(1, (int) ($_GET["pagina"] ?? 1));
$pagina = min($pagina, $totalPaginas);

$inicio = ($pagina - 1) * $limite;

$sql = "SELECT * FROM noticias
        ORDER BY fecha DESC, id DESC
        LIMIT ? OFFSET ?";

$stmt = $db->prepare($sql);
$stmt->bind_param("ii", $limite, $inicio);
$stmt->execute();

$noticias = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de noticias | Atlántida</title>
    <link rel="icon" href="../img/club/logo.png">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <?php require_once "../includes/menu.php"; ?>

    <main>

        <h2>Gestión de noticias</h2>

        <section class="panel">

            <h3>Publicar noticia</h3>

            <?php if ($mensaje != "") { ?>
                <p class="error"><?= htmlspecialchars($mensaje) ?></p>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" maxlength="150" required>

                <label for="contenido">Contenido</label>
                <textarea id="contenido" name="contenido" required></textarea>

                <label for="fecha">Fecha</label>
                <input type="date" id="fecha" name="fecha"
                    value="<?= date("Y-m-d") ?>" required>

                <label for="imagen">Imagen</label>
                <input type="file" id="imagen" name="imagen"
                    accept="image/jpeg,image/png">

                <button type="submit">Publicar noticia</button>

            </form>

        </section>

        <section>

            <h3>Noticias publicadas</h3>

            <div class="tarjetas noticias">

                <?php while ($noticia = $noticias->fetch_assoc()) { ?>

                    <article class="tarjeta">

                        <?php if (!empty($noticia["imagen"])) { ?>

                            <img src="../img/noticias/<?= htmlspecialchars($noticia["imagen"]) ?>"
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

            <div class="paginacion">

                <?php for ($i = 1; $i <= $totalPaginas; $i++) { ?>

                    <a href="?pagina=<?= $i ?>"
                        class="<?= $i == $pagina ? "activa" : "" ?>">
                        <?= $i ?>
                    </a>

                <?php } ?>

            </div>

        </section>

    </main>

</body>

</html>