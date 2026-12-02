<?php

if (session_status() == PHP_SESSION_NONE) {

    session_name("CLUB_ATLANTIDA");
    session_start();
}

function sesionIniciada()
{

    return isset($_SESSION["usuario_id"]);
}

function esAdmin()
{

    return sesionIniciada() && $_SESSION["tipo"] == "admin";
}

function esSocio()
{

    return sesionIniciada() && $_SESSION["tipo"] == "socio";
}

function exigirAdmin()
{

    if (!esAdmin()) {

        header("Location: ../index.php");
        exit;
    }
}

function exigirSocio()
{

    if (!esSocio()) {

        header("Location: ../index.php");
        exit;
    }
}
