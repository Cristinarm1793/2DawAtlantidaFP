<?php

session_start();

require_once "includes/conexion.php";

$login = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

$sql = "SELECT * FROM usuarios WHERE login = ?";

$stmt = $db->prepare($sql);
$stmt->bind_param("s", $login);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 1) {

    $usuario = $resultado->fetch_assoc();

    if (password_verify($password, $usuario["password"])) {

        session_regenerate_id(true);

        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["login"] = $usuario["login"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["tipo"] = $usuario["tipo"];

        header("Location: index.php");
        exit;
    }
}

header("Location: index.php?error=1");
exit;
