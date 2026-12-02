<?php

require_once "funciones.php";

$pagina_actual = basename($_SERVER["PHP_SELF"]);

$privilegios = true;
$mensajeAcceso = "";

if (
    !isset($_SESSION["usuario_id"]) &&
    $pagina_actual != "index.php" &&
    $pagina_actual != "usuarios.php"
) {

    $mensajeAcceso = "Tienes que iniciar sesión.";
    $privilegios = false;
} elseif (
    isset($_SESSION["usuario_id"]) &&
    $pagina_actual == "servicios.php" &&
    $_SESSION["tipo"] == "normal"
) {

    $mensajeAcceso = "No tienes permiso para acceder a Servicios.";
    $privilegios = false;
}

?>

<header>

    <div class="header-content">

        <div>
            <h1>Bienvenido a Mi Página Web</h1>

            <?php

            if (!$privilegios) {
                echo "<h2>$mensajeAcceso</h2>";
            }

            if (isset($_GET["error"])) {
                echo "<p>Usuario o contraseña incorrectos.</p>";
            }

            ?>

        </div>

        <?php

        if (isset($_SESSION["usuario_id"])) {

            echo formulario_sesion_iniciada(
                $_SESSION["nombre"]
            );
        } else {

            echo formulario_para_iniciar_sesion(
                $pagina_actual
            );
        }

        ?>

    </div>

</header>

<?php

echo menu_navegacion();

if (!$privilegios) {
    exit;
}
?>