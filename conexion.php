
 <?php

$host = "localhost";

$db   = "mundiales";

$user = "root";

$pass = "1234";
 
try {

    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
    echo "Conexión exitosa";

} catch (PDOException $e) {

    die("Error de conexión: " . $e->getMessage());

}

?>
 