<?php
    $host = "db";
    $user = "sebas";
    $pass = "servicampo";
    $db = "servicampo";

    try {
        $hostPDO = "mysql:host=$host; dbname=$db";
        $myPDO = new PDO($hostPDO, $user, $pass);
    } catch (PDOException $e) {
        echo "conexion fallida( ".$e->getMessage()." )";
    }
?>
