// game.js
// Lógica del juego de penales y animaciones simples.

// Referencias a elementos del DOM
var ball = document.getElementById('ball');
var goalkeeper = document.getElementById('goalkeeper');
var shootButton = document.getElementById('shoot-button');
var statusMessage = document.getElementById('status-message');
var scoreSpan = document.getElementById('score');
var shotsSpan = document.getElementById('shots');

// Marcador
var goals = 0;
var shots = 0;

// Posición inicial del balón
var ballStart = {
    x: 600 / 2 - 12, // campo ancho 600, balón 24
    y: 350 - 40 - 24 // bottom: 40px, altura balón 24
};

// Posiciones de destino aproximadas en la portería para cada combinación
// Usamos coordenadas relativas dentro del campo.
var shotTargets = {
    left: {
        low:   { x: 600 / 2 - 120, y: 40 + 120 - 20 },
        medium:{ x: 600 / 2 - 120, y: 40 + 60 },
        high:  { x: 600 / 2 - 120, y: 40 + 10 }
    },
    center: {
        low:   { x: 600 / 2 - 12,  y: 40 + 120 - 20 },
        medium:{ x: 600 / 2 - 12,  y: 40 + 60 },
        high:  { x: 600 / 2 - 12,  y: 40 + 10 }
    },
    right: {
        low:   { x: 600 / 2 + 120, y: 40 + 120 - 20 },
        medium:{ x: 600 / 2 + 120, y: 40 + 60 },
        high:  { x: 600 / 2 + 120, y: 40 + 10 }
    }
};

// Posiciones posibles del portero (izquierda, centro, derecha)
var keeperPositions = {
    left: 600 / 2 - 120 - 30, // centro de la zona izquierda
    center: 600 / 2 - 30,     // centro
    right: 600 / 2 + 120 - 30 // centro de la zona derecha
};

// Estado de animación
var isShooting = false;

// Función para obtener la opción seleccionada de un grupo de radios
function getSelectedRadioValue(name) {
    var radios = document.getElementsByName(name);
    for (var i = 0; i < radios.length; i++) {
        if (radios[i].checked) {
            return radios[i].value;
        }
    }
    return null;
}

// Reinicia la posición del balón
function resetBallPosition() {
    ball.style.left = ballStart.x + 'px';
    ball.style.top = ballStart.y + 'px';
}

// Mueve el portero a una posición (left, center, right) con una animación simple
function animateGoalkeeper(targetPosX, callback) {
    var currentX = goalkeeper.offsetLeft;
    var speed = 8;
    var direction = targetPosX > currentX ? 1 : -1;

    var interval = setInterval(function () {
        currentX += direction * speed;

        if ((direction === 1 && currentX >= targetPosX) ||
            (direction === -1 && currentX <= targetPosX)) {
            currentX = targetPosX;
            clearInterval(interval);
            if (callback) callback();
        }

        goalkeeper.style.left = currentX + 'px';
    }, 16);
}

// Anima el balón desde su posición inicial hasta el objetivo
function animateBall(target, callback) {
    var currentX = ball.offsetLeft;
    var currentY = ball.offsetTop;

    var frames = 40; // duración de la animación
    var frame = 0;

    var deltaX = target.x - currentX;
    var deltaY = target.y - currentY;

    var interval = setInterval(function () {
        frame++;
        var t = frame / frames;

        // Movimiento lineal simple
        var newX = currentX + deltaX * t;
        var newY = currentY + deltaY * t;

        ball.style.left = newX + 'px';
        ball.style.top = newY + 'px';

        if (frame >= frames) {
            clearInterval(interval);
            if (callback) callback();
        }
    }, 16);
}

// Determina si el portero ataja el tiro
function isSaved(shotDir, shotHeight, keeperDir) {
    // Lógica sencilla:
    // - Si el portero adivina la misma dirección (left/center/right),
    //   tiene alta probabilidad de atajar.
    // - Si no, es gol salvo que el tiro vaya "fuera" por azar.
    var random = Math.random();

    // Probabilidad de que el tiro vaya fuera (independiente del portero)
    if (random < 0.08) {
        return 'missed'; // fuera
    }

    // Portero adivina dirección
    if (keeperDir === shotDir) {
        // Probabilidad de atajar si adivina dirección
        if (random < 0.75) {
            return 'saved';
        } else {
            return 'goal';
        }
    } else {
        // Portero no adivina dirección: casi siempre gol
        if (random < 0.95) {
            return 'goal';
        } else {
            return 'saved'; // atajada milagrosa
        }
    }
}

// Actualiza el marcador en pantalla
function updateScoreboard() {
    scoreSpan.textContent = 'Goles: ' + goals;
    shotsSpan.textContent = 'Tiros: ' + shots;
}

// Maneja el clic en "Chutar"
shootButton.addEventListener('click', function () {
    if (isShooting) return; // evitar múltiples tiros simultáneos

    var direction = getSelectedRadioValue('direction');
    var height = getSelectedRadioValue('height');

    if (!direction || !height) {
        statusMessage.textContent = 'Debes elegir dirección y altura.';
        return;
    }

    isShooting = true;
    shootButton.disabled = true;
    statusMessage.textContent = 'Disparando...';

    // Determinar destino del balón
    var target = shotTargets[direction][height];

    // Determinar movimiento del portero (elige aleatoriamente una dirección)
    var keeperDirs = ['left', 'center', 'right'];
    var keeperDir = keeperDirs[Math.floor(Math.random() * keeperDirs.length)];
    var keeperTargetX = keeperPositions[keeperDir];

    // Primero animamos al portero hacia su lado
    animateGoalkeeper(keeperTargetX, function () {
        // Luego animamos el balón hacia la portería
        animateBall(target, function () {
            // Una vez que el balón llega, determinamos el resultado
            var result = isSaved(direction, height, keeperDir);

            shots++;
            if (result === 'goal') {
                goals++;
                statusMessage.textContent = '¡Gol!';
                statusMessage.className = 'goal';
            } else if (result === 'saved') {
                statusMessage.textContent = '¡Atajado por el portero!';
                statusMessage.className = 'saved';
            } else {
                statusMessage.textContent = '¡Fuera!';
                statusMessage.className = 'missed';
            }

            updateScoreboard();

            // Pequeña pausa y luego reiniciamos balón y portero
            setTimeout(function () {
                resetBallPosition();
                // Regresar portero al centro
                animateGoalkeeper(keeperPositions.center, function () {
                    isShooting = false;
                    shootButton.disabled = false;
                    if (result === 'goal') {
                        statusMessage.textContent = 'Buen tiro. Elige otra dirección y altura.';
                    } else {
                        statusMessage.textContent = 'Intenta de nuevo. Elige dirección y altura.';
                    }
                    statusMessage.className = '';
                });
            }, 600);
        });
    });
});

// Inicialización
window.addEventListener('load', function () {
    resetBallPosition();
    // Aseguramos portero en el centro
    goalkeeper.style.left = keeperPositions.center + 'px';
    updateScoreboard();
});
