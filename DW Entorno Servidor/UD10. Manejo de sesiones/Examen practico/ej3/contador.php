<?php
// Contador de visitas 
session_start();

$_SESSION['visitas'] = ($_SESSION['visitas'] ?? 0) + 1;

// echo "Has visitado esta página " . $_SESSION['visitas'] . " veces.";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contador</title>
</head>

<body>
    <p>Has visitado esta pagina <?= htmlspecialchars($_SESSION['visitas'], ENT_QUOTES, 'UTF-8'); ?> veces.</p>
</body>

</html>