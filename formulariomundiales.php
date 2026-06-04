<?php
require_once 'conexion.php';
require_once 'Funciones.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $anio = $_POST["anio"];
    $sede = $_POST["sede"];
    $campeon = $_POST["campeon"];
    $subcampeon = $_POST["subcampeon"];
    $tercer_lugar = $_POST["tercer_lugar"];
    $cantidad_selecciones = $_POST["cantidad_selecciones"];
    $estadio = $_POST["estadio"];
    $goles = $_POST["goles"];
    $goleador = $_POST["goleador"];
    $final = $_POST["final"];

    insertarMundial(
        $pdo,
        $anio,
        $sede,
        $campeon,
        $subcampeon,
        $tercer_lugar,
        $cantidad_selecciones,
        $estadio,
        $goles,
        $goleador,
        $final,

    );

    echo "<div class='mensaje-exito'>✔ Datos del Mundial $anio guardados correctamente.</div>";
}
?>

<!DOCTYPE html>
<html lang="es">

<div class="lluvia-brasil">
    <?php
    for ($i = 0; $i < 50; $i++) {
        $esLogo = rand(0, 1) === 1;
        $left = rand(0, 100);
        $size = rand(30, 55);
        $delay = rand(0, 200) / 100;
        $duracion = rand(30, 60) / 10;
        $imagen = "imagenes/worldcup.png";

        if ($esLogo) {
            echo "<img class='icono-lluvia'
                src='$imagen'
                style='
                    left: {$left}%;
                    width: {$size}px;
                    height: {$size}px;
                    animation-delay: {$delay}s;
                    animation-duration: {$duracion}s;
                '>";
        } else {
            echo "<div class='icono-lluvia'
                style='
                    left: {$left}%;
                    font-size: {$size}px;
                    animation-delay: {$delay}s;
                    animation-duration: {$duracion}s;
                '>
                ⚽
              </div>";
        }
    }
    ?>
</div>

<head>
    <meta charset="UTF-8">
    <title>Registro de Mundiales - Qatar 2026</title>
    <link rel="stylesheet" href="formulario.css">
</head>

<body>

    <h1>Qatar 2026 — Registro de Mundiales</h1>

    <div class="form-container">
        <form method="POST">

            <label>Año del Mundial</label>
            <select name="anio" required>
                <option value="">Seleccione un año</option>
                <?php
                $anios = [
                    1930,
                    1934,
                    1938,
                    1950,
                    1954,
                    1958,
                    1962,
                    1966,
                    1970,
                    1974,
                    1978,
                    1982,
                    1986,
                    1990,
                    1994,
                    1998,
                    2002,
                    2006,
                    2010,
                    2014,
                    2018,
                    2022,
                    2026,
                    2030
                ];

                foreach ($anios as $a) {
                    echo "<option value='$a'>$a</option>";
                }
                ?>
            </select>

            <label>País Sede</label>
            <input type="text" name="sede" required>

            <label>Campeón</label>
            <input type="text" name="campeon" required>

            <label>Subcampeón</label>
            <input type="text" name="subcampeon" required>

            <label>Tercer Lugar</label>
            <input type="text" name="tercer_lugar" required>

            <label>Total de Equipos</label>
            <input type="number" name="cantidad_selecciones" required>

            <label>resultado</label>
            <input type="number" name="final" required>

            <label>estadio</label>
            <input type="text" name="estadio" required>

            <label>Total de Goles</label>
            <input type="number" name="goles" required>

            <label>Máximo Goleador (Bota de Oro)</label>
            <input type="text" name="goleador" required>

            <button type="submit">Guardar Mundial</button>

            <button type="button" onclick="window.location.href='CopaMundial.php'">
                Ver Tabla de Mundiales
            </button>

        </form>
    </div>

</body>

</html>