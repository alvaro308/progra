<?php

function equipoAClase($equipo) {
    $equipo = strtolower($equipo);

    $equipo = str_replace(
        ['á','é','í','ó','ú','ñ'],
        ['a','e','i','o','u','n'],
        $equipo
    );

    $especiales = [
        "manchester united" => "manutd",
        "tottenham hotspur" => "tottenham",
        "inter de miami" => "intermiami",
        "seleccion de argentina" => "argentina",
        "seleccion de portugal" => "portugal"
    ];

    if (isset($especiales[$equipo])) {
        return $especiales[$equipo];
    }

    return str_replace(" ", "", $equipo);
}

$trofeos = [
    "barcelona" => [
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/uefa-champions-league.c16cec3d.png", "name" => "5 Champions League"],
        ["img" => "https://assets.football-logos.cc/logos/spain/700x700/la-liga.362cd1ca.png", "name" => "27 Ligas"],
        ["img" => "https://assets.football-logos.cc/logos/spain/700x700/copa-del-rey.a3ebbbe0.png", "name" => "31 Copas del Rey"]
    ],

    "realmadrid" => [
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/uefa-champions-league.c16cec3d.png", "name" => "15 Champions League"],
        ["img" => "https://assets.football-logos.cc/logos/spain/700x700/la-liga.362cd1ca.png", "name" => "36 Ligas"],
        ["img" => "https://assets.football-logos.cc/logos/spain/700x700/copa-del-rey.a3ebbbe0.png", "name" => "20 Copas del Rey"]
    ],

    "manutd" => [
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/uefa-champions-league.c16cec3d.png", "name" => "3 Champions League"],
        ["img" => "https://assets.football-logos.cc/logos/england/700x700/english-premier-league.d4bcfa9d.png", "name" => "20 Premier League"],
        ["img" => "https://assets.football-logos.cc/logos/england/700x700/emirates-fa-cup.34212029.png", "name" => "12 FA Cups"]
    ],

    "tottenham" => [
        ["img" => "https://assets.football-logos.cc/logos/england/700x700/emirates-fa-cup.34212029.png", "name" => "8 FA Cups"],
        ["img" => "https://assets.football-logos.cc/logos/england/700x700/english-premier-league.d4bcfa9d.png", "name" => "2 premier league"],
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/uefa-europa-league.cec59481.png", "name" => "1 Copa UEFA"]
    ],

    "arsenal" => [
        ["img" => "https://assets.football-logos.cc/logos/england/700x700/english-premier-league.d4bcfa9d.png", "name" => "13 Premier League"],
        ["img" => "https://assets.football-logos.cc/logos/england/700x700/emirates-fa-cup.34212029.png", "name" => "14 FA Cups"],
        ["img" => "https://assets.football-logos.cc/logos/england/700x700/english-premier-league--no-text.a4faae06.png", "name" => "2 Copas de Europa"]
    ],

    "intermiami" => [
        ["img" => "https://www.pngall.com/wp-content/uploads/17/Leagues-Cup-Identity-Visual-Concept-PNG.png", "name" => "1 Leagues Cup (2023)"]
    ],

    "argentina" => [
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/fifa-world-cup-2026.7042846f.png", "name" => "3 Copas del Mundo"],
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/conmebol-copa-america-2024.4b3f575d.png", "name" => "15 Copas América"],
        ["img" => "https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEhWhotNp0Uaxw5rNPGW3JT8fWzKOrhhBWpUu4-6pomnqKRzGWmghvQW-Gy-OdgG1kmn3J9cqdgWofnYqM7kry5KqrpgJ7zJFtD3WEoRlnwhE1z7m1DMKB54Jgri5n53p5ssny8qH8ilZIMTeJiKKChyBZvCFQPeKTFn5Ipf60edV1iE443EfM867XV7/w1200-h630-p-k-no-nu/Finalissima.png", "name" => "1 Finalissima"]
    ],

    "portugal" => [
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/uefa-euro-2024.58440669.png", "name" => "1 Eurocopa"],
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/uefa-nations-league.178b1e72.png", "name" => "1 Nations League"]
    ],

    "benfica" => [
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/uefa-champions-league.c16cec3d.png", "name" => "2 Champions League"],
        ["img" => "https://assets.football-logos.cc/logos/portugal/700x700/primeira-liga.bedff667.png", "name" => "38 Ligas"],
        ["img" => "https://assets.football-logos.cc/logos/portugal/700x700/taca-de-portugal.5ace9934.png", "name" => "26 Copas de Portugal"]
    ],

    "porto" => [
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/uefa-champions-league.c16cec3d.png", "name" => "2 Champions League"],
        ["img" => "https://assets.football-logos.cc/logos/portugal/700x700/primeira-liga.bedff667.png", "name" => "30 Ligas"],
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/uefa-europa-league.cec59481.png", "name" => "2 Europa League"],
        ["img" => "https://assets.football-logos.cc/logos/tournaments/700x700/fifa-intercontinental-cup.bb1b0b16.png", "name" => "1 Intercontinental"]
    ]
];





$personas = [
    ["Álvaro", "Barcelona", "20/01/2013", "Artemisa", 13, "Reguetón", "Tom Holland"],
    ["López", "Real Madrid", "22/05/2013", "Nicaragua", 13, "Popular", "Will Smith"],
    ["Martínez", "Manchester United", "14/08/2012", "Costa Rica", 14, "Rock", "Dwayne Johnson"],
    ["Santos", "Tottenham Hotspur", "10/03/2012", "Chile", 14, "Pop", "Chris Evans"],
    ["Ramírez", "Arsenal", "05/11/2011", "México", 15, "Trap", "Keanu Reeves"],
    ["Gómez", "Inter de Miami", "18/07/2013", "Colombia", 13, "Salsa", "Johnny Depp"],
    ["Fernández", "Selección de Argentina", "29/09/2012", "Argentina", 14, "Cumbia", "Robert Downey Jr."],
    ["Torres", "Selección de Portugal", "03/02/2011", "Perú", 15, "Merengue", "Mark Wahlberg"],
    ["Navarro", "Benfica", "06/01/2012", "Guatemala", 14, "Indie", "Hugh Jackman"],
    ["Suárez", "Porto", "25/09/2013", "Venezuela", 13, "Reggaetón", "Zac Efron"]
];

$clubSeleccionado = $_GET["club"] ?? null;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Tabla PHP</title>
    <link rel="stylesheet" href="prueba.css">
</head>

<body>

    <h1>Hola mundo</h1>

    <table class="tabla">
        <tr>
            <th>Nombre</th>
            <th>Equipo favorito</th>
            <th>Fecha de nacimiento</th>
            <th>Ciudad de nacimiento</th>
            <th>Edad</th>
            <th>Música favorita</th>
            <th>Actor favorito</th>
        </tr>

        <?php foreach ($personas as $p): ?>
            <?php $clase = equipoAClase($p[1]); ?>
            <tr onclick="window.location='?club=<?= $clase ?>'">
                <td><?= $p[0] ?></td>

                <td class="equipo">
                    <div class="logo <?= $clase ?>"></div>
                    <span class="nombre-equipo"><?= $p[1] ?></span>
                </td>

                <td><?= $p[2] ?></td>
                <td><?= $p[3] ?></td>
                <td><?= $p[4] ?></td>
                <td><?= $p[5] ?></td>
                <td><?= $p[6] ?></td>
            </tr>

            <?php if ($clubSeleccionado === $clase): ?>
                <tr>
                    <td colspan="7">
                        <div class="trofeos-box">
                            <h3>Trofeos de <?= $p[1] ?>:</h3>

                            <ul class="trofeos-list">
                                <?php foreach ($trofeos[$clase] as $t): ?>
                                    <li class="trofeo-item">
                                        <img class="trofeo-img" src="<?= $t['img'] ?>" alt="Trofeo">
                                        <div class="trofeo-text"><?= $t['name'] ?></div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                        </div>
                    </td>
                </tr>
            <?php endif; ?>

        <?php endforeach; ?>

    </table>

</body>

</html>
