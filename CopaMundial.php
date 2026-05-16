<?php
require_once 'funciones.php';
require_once 'conexion.php';
$futbol = obtenerFutbol($pdo) ?? [];
 
$mundiales = $futbol;

    $titleCount = [];
$mundialDetailed = [];

foreach ($mundiales as $row) {
    $team = $row["campeon"];

    if (!isset($titleCount[$team])) {
        $titleCount[$team] = 0;
    }
    $titleCount[$team]++;

    // añadimos copas acumuladas a la fila
    $row["copas"] = $titleCount[$team];
    $mundialDetailed[] = $row;
}

$mundiales = $mundialDetailed;

// ordenar ranking de títulos
$sorted = $titleCount;
arsort($sorted);
$rankMap = array_keys($sorted);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Copa Mundial</title>
    <link rel="stylesheet" href="CopaMundial.css">
     <link rel="stylesheet" href="mundiales.css">
</head>
<body>

<!-- Campo de fútbol CSS -->
<div class="area-izq"></div>
<div class="area-chica-izq"></div>
<div class="area-der"></div>
<div class="area-chica-der"></div>
<div class="porteria-izq"></div>
<div class="porteria-der"></div>

<h1>Historial de Copas del Mundo</h1>
<p class="descripcion">Campeones, sedes, goleadores y copas acumuladas.</p>

<!-- BOTÓN DEL JUEGO -->
<a href="index.php" class="boton-juego">🎮 Juego de Fútbol</a> 
 <a href="redeSociales.php" class="redes-sociales">redes sociales</a>
  <a href="championsLeague.php" class="championsLeague">champions League</a>
  <a href="formulariomundiales.php" class="mundiales">registro de mundiales</a>

   <!-- CONTADOR DE TÍTULOS -->
    <div class="champions-counter">
        <h2>🏆 Títulos por equipo</h2>
        <div class="counter-grid">
            <?php foreach ($titleCount as $team => $count): ?>
                <?php
                $rank = array_search($team, $rankMap) + 1;
                $medal = $rank === 1 ? "gold" : ($rank === 2 ? "silver" : ($rank === 3 ? "bronze" : ""));
                ?>
                <div class="counter-card <?= $medal ?>">
                    <strong><?= htmlspecialchars($team) ?></strong>
                    <span class="count" data-count="<?= $count ?>">0</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<table>
    <thead>
        <tr>
            <th>Año</th>
            <th>Sede</th>
            <th>Campeón</th>
            <th>Copas</th>
            <th>Subcampeón</th>
            <th>Tercer Lugar</th>
            <th>Final</th>
            <th>Estadio</th>
            <th>Goleador</th>
            <th> cantidad Selecciones</th>
            <th>Goles</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($mundiales as $m): ?>
        <tr>
            <td><?= $m['anio'] ?></td>
            <td><?= $m['sede'] ?></td>
            <td><?= $m['campeon'] ?></td>
            <td><?= $m['copas'] ?></td>
            <td><?= $m['subcampeon'] ?></td>
            <td><?= $m['tercer_lugar'] ?></td>
            <td><?= $m['final'] ?></td>
            <td><?= $m['estadio'] ?></td>
            <td><?= $m['goleador'] ?></td>
            <td><?= $m['cantidad_selecciones'] ?></td>
            <td><?= $m['goles'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<footer>
    <small>Datos históricos de los Mundiales de Fútbol.</small>
</footer>
 
<script>
// contador animado de títulos prueba 
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".count").forEach(c => {
        const target = +c.dataset.count;
        let n = 0;
        const step = Math.max(1, Math.ceil(target / 40));
        const animate = () => {
            n += step;
            if (n >= target) n = target;
            c.textContent = n;
            if (n < target) requestAnimationFrame(animate)-;
        };
        animate();
    });


});
</script>

</body>
</html>
