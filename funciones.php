<?php
require_once 'conexion.php';

function obtenerFutbol($pdo) {
    $sql = "SELECT * FROM copadelmundo";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerChampions($pdo) {
    $sql = "SELECT * FROM championsleague";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertarMundial(
    $pdo, $anio, $sede, $campeon, $subcampeon, $tercer_lugar,
    $cantidad_selecciones, $goles, $estadio, $goleador,  $final
) {

    $sql = "INSERT INTO copadelmundo 
            (anio, sede, campeon, subcampeon, tercer_lugar, cantidad_selecciones, goles,estadio, goleador,  final)
            VALUES 
            (:anio, :sede, :campeon, :subcampeon, :tercer_lugar, :cantidad_selecciones, :goles, :estadio, :goleador, :final  )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':anio' => $anio,
        ':sede' => $sede,
        ':campeon' => $campeon,
        ':subcampeon' => $subcampeon,
        ':tercer_lugar' => $tercer_lugar,
        ':cantidad_selecciones' => $cantidad_selecciones,
        ':goles' => $goles,
        ':estadio' => $estadio,
        ':goleador' => $goleador,
      
        ':final' => $final
    ]);
}
?>
