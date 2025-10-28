<?php

require_once __DIR__ . '/../config/config.php';

class Database {
    private static $conn = null;

    public static function getConnection() {
        if (self::$conn === null) {
            $config = Config::getInstance()->getDbConfig();
            self::$conn = new mysqli(
                $config['host'],
                $config['user'],
                $config['pass'],
                $config['dbname']
            );

            if (self::$conn->connect_error) {
                die("Connection failed: " . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }
}
