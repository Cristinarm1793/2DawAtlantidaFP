<?php

require_once "../includes/sesiones.php";
require_once "../includes/conexion.php";

exigirSocio();

$id = $_SESSION["usuario_id"];

$mes = (int) ($_GET["mes"] ?? date("n"));
$anio = (int) ($_GET["anio"] ?? date("Y"));

if ($mes < 1 || $mes > 12 || $anio < 1900 || $anio > 2100) {

    $mes = (int) date("n");
    $anio = (int) date("Y");
}

$meses = [
    1 => "Enero",
    2 => "Febrero",
    3 => "Marzo",
    4 => "Abril",
    5 => "Mayo",
    6 => "Junio",
    7 => "Julio",
    8 => "Agosto",
    9 => "Septiembre",
    10 => "Octubre",
    11 => "Noviembre",
    12 => "Diciembre"
];

$primerDia = mktime(0, 0, 0, $mes, 1, $anio);

$diasMes = (int) date("t", $primerDia);

$inicioSemana = (int) date("N", $primerDia);

$fechaInicio = date("Y-m-01", $primerDia);
$fechaFin = date("Y-m-t", $primerDia);

$anterior = strtotime("-1 month", $primerDia);
$siguiente = strtotime("+1 month", $primerDia);

$sql = "SELECT citas.fecha, citas.hora,
        servicios.nombre AS servicio
        FROM citas
        INNER JOIN servicios ON citas.servicio_id = servicios.id
        WHERE citas.cliente_id = ?
        AND citas.fecha BETWEEN ? AND ?
        ORDER BY citas.fecha, citas.hora";

$stmt = $db->prepare($sql);
$stmt->bind_param("iss", $id, $fechaInicio, $fechaFin);
$stmt->execute();

$resultado = $stmt->get_result();

$citas = [];

while ($fila = $resultado->fetch_assoc()) {

    $dia = (int) date("j", strtotime($fila["fecha"]));

    $citas[$dia][] = $fila;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis citas | Atlántida</title>
    <link rel="icon" href="../img/club/logo.png">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <?php require_once "../includes/menu.php"; ?>

    <main>

        <h2>Mis citas</h2>

        <p>Consulta las actividades y entrenamientos que tienes asignados.</p>

        <section class="panel">

            <div class="cabecera-calendario">

                <a
                    class="boton"
                    href="?mes=<?= date("n", $anterior) ?>&anio=<?= date("Y", $anterior) ?>">
                    Anterior
                </a>

                <h3><?= $meses[$mes] ?> <?= $anio ?></h3>

                <a
                    class="boton"
                    href="?mes=<?= date("n", $siguiente) ?>&anio=<?= date("Y", $siguiente) ?>">
                    Siguiente
                </a>

            </div>

            <div class="tabla-responsive">

                <table class="calendario">

                    <thead>

                        <tr>
                            <th>Lunes</th>
                            <th>Martes</th>
                            <th>Miércoles</th>
                            <th>Jueves</th>
                            <th>Viernes</th>
                            <th>Sábado</th>
                            <th>Domingo</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <?php for ($i = 1; $i < $inicioSemana; $i++) { ?>

                                <td class="dia-vacio"></td>

                            <?php } ?>

                            <?php

                            $posicion = $inicioSemana;

                            for ($dia = 1; $dia <= $diasMes; $dia++) {

                                $fechaDia = sprintf("%04d-%02d-%02d", $anio, $mes, $dia);

                            ?>

                                <td class="<?= $fechaDia == date("Y-m-d") ? "hoy" : "" ?>">

                                    <strong><?= $dia ?></strong>

                                    <?php if (isset($citas[$dia])) { ?>

                                        <?php foreach ($citas[$dia] as $cita) { ?>

                                            <div class="evento">

                                                <strong>
                                                    <?= substr($cita["hora"], 0, 5) ?>
                                                </strong>

                                                <span>
                                                    <?= htmlspecialchars($cita["servicio"]) ?>
                                                </span>

                                            </div>

                                        <?php } ?>

                                    <?php } ?>

                                </td>

                                <?php if ($posicion == 7 && $dia < $diasMes) { ?>

                        </tr>
                        <tr>

                            <?php $posicion = 0; ?>

                        <?php } ?>

                        <?php $posicion++; ?>

                    <?php } ?>

                    <?php while ($posicion <= 7) { ?>

                        <td class="dia-vacio"></td>

                        <?php $posicion++; ?>

                    <?php } ?>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</body>

</html>