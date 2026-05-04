<?php

class Conexion{

    public static function conectar(){

        $host     = getenv('DB_HOST') ?: 'mysql-db';
        $dbname   = getenv('DB_NAME') ?: 'sistemaweb';
        $username = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASS');

        try {

            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;
        } catch (PDOException $e) {

            error_log("Error de conexion BD: " . $e->getMessage());
            die("Error de conexion a base de datos.");
        }
    }
}

