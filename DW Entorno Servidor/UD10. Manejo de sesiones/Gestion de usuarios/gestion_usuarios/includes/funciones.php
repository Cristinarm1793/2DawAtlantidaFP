<?php

function formulario_para_iniciar_sesion($pagina_actual)
{
    return "
        <div class='login-container'>
            <form class='login-form'
                  action='login.php'
                  method='POST'>

                <label for='username'>Usuario:</label>

                <input type='text'
                       id='username'
                       name='username'
                       required>

                <label for='password'>Contraseña:</label>

                <input type='password'
                       id='password'
                       name='password'
                       required>

                <button type='submit'>
                    Iniciar sesión
                </button>

            </form>
        </div>";
}

function formulario_sesion_iniciada($nombre_usuario)
{
    $nombre_usuario = htmlspecialchars($nombre_usuario);

    return "
        <div class='login-container'>
            <form class='login-form'
                  action='logout.php'
                  method='POST'>

                <label>Usuario: $nombre_usuario</label>

                <button type='submit'>
                    Cerrar sesión
                </button>

            </form>
        </div>";
}

function menu_navegacion()
{
    $menu = "<nav><ul>";

    $menu .= "<li><a href='index.php'>Inicio</a></li>";

    if (isset($_SESSION["usuario_id"])) {

        $menu .= "<li><a href='nosotros.php'>Nosotros</a></li>";

        if (
            $_SESSION["tipo"] == "admin" ||
            $_SESSION["tipo"] == "socio"
        ) {
            $menu .= "<li><a href='servicios.php'>Servicios</a></li>";
        }

        $menu .= "<li><a href='contacto.php'>Contacto</a></li>";
    }

    $menu .= "<li><a href='usuarios.php'>Usuarios</a></li>";

    $menu .= "</ul></nav>";

    return $menu;
}
