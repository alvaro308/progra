<?php
// index.php
// Página principal que genera el HTML y referencia al CSS y JS.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Minijuego de Penales 2D</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Minijuego de Penales 2D</h1>

    <div id="scoreboard">
        <span id="score">Goles: 0</span> |
        <span id="shots">Tiros: 0</span>
    </div>

    <div id="status-message">Elige dirección y altura, luego pulsa "Chutar".</div>

    <div id="field">
        <!-- Portería -->
        <div id="goal">
            <!-- Portero -->
            <div id="goalkeeper"></div>
        </div>

        <!-- Balón -->
        <div id="ball"></div>
    </div>

    <div id="controls">
        <div class="control-group">
            <h3>Dirección</h3>
            <label><input type="radio" name="direction" value="left"> Izquierda</label>
            <label><input type="radio" name="direction" value="center" checked> Centro</label>
            <label><input type="radio" name="direction" value="right"> Derecha</label>
        </div>

        <div class="control-group">
            <h3>Altura</h3>
            <label><input type="radio" name="height" value="low" checked> Baja</label>
            <label><input type="radio" name="height" value="medium"> Media</label>
            <label><input type="radio" name="height" value="high"> Alta</label>
        </div>

        <button id="shoot-button">Chutar</button>
    </div>

    <script src="game.js"></script>
</body>
</html>
