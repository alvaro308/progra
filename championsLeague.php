<?php
// =========================
// LISTA DETALLADA DE CHAMPIONS
// =========================
// Campos por fila:
// season (1955-56), year (1956), champion, runner_up, final_score,
// stadium, top_scorer, clubs, goals
require_once 'funciones.php';
require_once 'conexion.php';
$futbol = obtenerChampions($pdo) ?? [];
 
$champions = $futbol;
    


// =========================
// CÁLCULO DE COPAS POR EQUIPO
// =========================
$titleCount = [];
$championsDetailed = [];

foreach ($champions as $row) {
    $team = $row["champion"];

    if (!isset($titleCount[$team])) {
        $titleCount[$team] = 0;
    }
    $titleCount[$team]++;

    // añadimos copas acumuladas a la fila
    $row["cups"] = $titleCount[$team];
    $championsDetailed[] = $row;
}

$champions = $championsDetailed;

// ordenar ranking de títulos
$sorted = $titleCount;
arsort($sorted);
$rankMap = array_keys($sorted);

// =========================
// LOGOS football-logos.cc
// =========================
$logos = [
    "Real Madrid"        => "https://assets.football-logos.cc/logos/spain/700x700/real-madrid.81d3d699.png",
    "Benfica"            => "https://assets.football-logos.cc/logos/portugal/700x700/benfica.373a95ac.png",
    "AC Milan"           => "https://assets.football-logos.cc/logos/italy/700x700/milan.23ad6174.png",
    "Inter de Milán"     => "https://assets.football-logos.cc/logos/italy/700x700/inter.305ef900.png",
    "Celtic"             => "https://assets.football-logos.cc/logos/scotland/700x700/celtic.d6169214.png",
    "Manchester United"  => "https://assets.football-logos.cc/logos/england/700x700/manchester-united.7e7044cd.png",
    "Feyenoord"          => "https://assets.football-logos.cc/logos/netherlands/700x700/feyenoord.c90273fe.png",
    "Ajax"               => "https://assets.football-logos.cc/logos/netherlands/700x700/ajax.c59b8b0d.png",
    "Bayern Múnich"      => "https://assets.football-logos.cc/logos/germany/700x700/bayern-munchen.90b9d770.png",
    "Liverpool"          => "https://assets.football-logos.cc/logos/england/700x700/liverpool.868c28cb.png",
    "Nottingham Forest"  => "https://assets.football-logos.cc/logos/england/700x700/nottingham-forest.0594f24a.png",
    "Aston Villa"        => "https://assets.football-logos.cc/logos/england/700x700/aston-villa.1c2803fb.png",
    "Hamburgo"           => "https://assets.football-logos.cc/logos/germany/700x700/hamburger-sv.761202ca.png",
    "Juventus"           => "https://assets.football-logos.cc/logos/italy/700x700/juventus.35f443cb.png",
    "Steaua Bucarest"    => "https://assets.football-logos.cc/logos/romania/700x700/fcsb.de3bdd93.png",
    "Oporto"             => "https://assets.football-logos.cc/logos/portugal/700x700/fc-porto.67cd9d9f.png",
    "PSV"                => "https://assets.football-logos.cc/logos/netherlands/700x700/psv.c5b68aa1.png",
    "Estrella Roja"      => "https://assets.football-logos.cc/logos/france/700x700/red-star-fc.de868140.png",
    "Barcelona"          => "https://assets.football-logos.cc/logos/spain/700x700/barcelona.efbb52fc.png",
    "Marsella"           => "https://assets.football-logos.cc/logos/france/700x700/marseille.1a8c6990.png",
    "Borussia Dortmund"  => "https://assets.football-logos.cc/logos/germany/700x700/borussia-dortmund.c2e456ab.png",
    "Manchester City"    => "https://assets.football-logos.cc/logos/england/700x700/manchester-city.73ad38e1.png",
    "Chelsea"            => "https://assets.football-logos.cc/logos/england/700x700/chelsea.2eebe03d.png",
    "paris-saint-germain" => "https://assets.football-logos.cc/logos/france/700x700/paris-saint-germain--2013-2024.d86e09e6.png",
];
?>
<!DOCTYPE html>
<html lang="es">
    <div class="ucl-buttons">
    <a href="http://localhost/PCPRIMERAPLICACION/index.php" class="ucl-btn game-btn">
        🎮 Juego de Fútbol
    </a>

    <a href="http://localhost/PCPRIMERAPLICACION/redeSociales.php" class="ucl-btn social-btn">
        Redes Sociales
    </a>
     <a href="http://localhost/PCPRIMERAPLICACION/copaMundial.php" class="ucl-btn worldcup-btn">
        🌍 Historia del Mundial
    </a>
</div>

<head>
    <meta charset="UTF-8">
    <title>Champions League – Historial completo</title>
    <link rel="stylesheet" href="championsLeague.css">
</head>
<body>

<button id="uefaProToggle" class="theme-toggle">UEFA PRO</button>

<div class="stars"></div>
<div class="overlay">

    <h1>Campeones de la Champions League</h1>
    <div class="subtitle">Historial completo desde 1955-56 hasta 2025-26</div>

    <!-- BUSCADOR -->
    <div class="search-box">searchUCL
        <input type="text" id="" placeholder="Buscar por año, temporada o equipo...">
    </div>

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

    <!-- TABLA PRINCIPAL -->
    <div class="table-container">
        <h2 class="section-title">Tabla histórica de la Champions League</h2>
        <table id="uclTable">
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Temporada</th>
                    <th>Campeón</th>
                    <th>Copas</th>
                    <th>Subcampeón</th>
                    <th>Final</span></th>
                    <th>Estadio</th>
                    <th>Goleador</th>
                    <th>Cant. clubes</th>
                    <th>Goles</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; foreach ($champions as $row): $i++; ?>
                    <tr style="animation-delay: <?= $i*0.03 ?>s">
                        <td><?= (int)$row["year"] ?></td>
                        <td><?= htmlspecialchars($row["season"]) ?></td>
                        <td>
                            <div class="team-cell">
                                <?php if (isset($logos[$row["champion"]])): ?>
                                    <img src="<?= $logos[$row["champion"]] ?>" alt="<?= htmlspecialchars($row["champion"]) ?>">
                                <?php endif; ?>
                                <?= htmlspecialchars($row["champion"]) ?>
                            </div>
                        </td>
                        <td><?= (int)$row["cups"] ?></td>
                        <td><?= htmlspecialchars($row["runner_up"]) ?></td>
                        <td><?= htmlspecialchars($row["final_score"]) ?></td>
                        <td><?= htmlspecialchars($row["stadium"]) ?></td>
                        <td><?= htmlspecialchars($row["top_scorer"]) ?></td>
                        <td><?= (int)$row["clubs"] ?></td>
                        <td><?= (int)$row["goals"] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
// contador animado de títulos
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".count").forEach(c => {
        const target = +c.dataset.count;
        let n = 0;
        const step = Math.max(1, Math.ceil(target / 40));
        const animate = () => {
            n += step;
            if (n >= target) n = target;
            c.textContent = n;
            if (n < target) requestAnimationFrame(animate);
        };
        animate();
    });

    // buscador
    const input = document.getElementById("searchUCL");
    const rows = document.querySelectorAll("#uclTable tbody tr");
    input.addEventListener("keyup", () => {
        const q = input.value.toLowerCase();
        rows.forEach(r => {
            r.style.display = r.textContent.toLowerCase().includes(q) ? "" : "none";
        });
    });

    // modo UEFA PRO
    const btn = document.getElementById("uefaProToggle");
    btn.addEventListener("click", () => {
        document.body.classList.toggle("uefa-pro");
    });
});
</script>

</body>
</html>
