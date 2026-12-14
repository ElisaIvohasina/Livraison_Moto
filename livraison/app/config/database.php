<?php

class Database {

    private static $host = "localhost";
    private static $dbname = "flight_mvc";
    private static $user = "root";
    private static $password = "";

    public static function getConnection() {

        try {

            $connexion = new PDO(
                "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4",
                self::$user,
                self::$password
            );

            $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $connexion;

        } catch (PDOException $e) {

            die("Erreur de connexion : " . $e->getMessage());

        }
    }
}
