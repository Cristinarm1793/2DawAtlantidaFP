<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function conectar(): mysqli
{
    $conexion = new mysqli('localhost', 'root', '', 'academia');

    $conexion->set_charset('utf8mb4');

    return $conexion;
}
