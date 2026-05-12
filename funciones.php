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

?>
 