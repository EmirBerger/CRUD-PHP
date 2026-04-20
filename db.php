<?php

    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "sistema";
    
    try {
        $connect = new PDO("mysql:host=$servidor; dbname=$bd", $usuario, $password);
    } catch (\PDOException $th) {
        throw new \PDOException($th->getMessage());
    }
?>