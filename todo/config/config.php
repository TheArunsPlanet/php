<?php

class Config {
    private static $instance = null;
    private $host = 'localhost';
    private $user = 'arun';
    private $pass = 'root';
    private $dbname = 'todo';

    private function __construct() {}

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Config();
        }
        return self::$instance;
    }

    public function getDbConfig() {
        return [
            'host' => $this->host,
            'user' => $this->user,
            'pass' => $this->pass,
            'dbname' => $this->dbname
        ];
    }
}
