<?php

class Database
{
    private $host = "localhost";
    private $dbname = "dblibreria";
    private $user = "root";
    private $password = "YadeNic1105.";
    private $conn;

    public function connect()
    {
        try {

            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $this->conn;

        } catch(PDOException $e) {

            die("Error de conexión: " . $e->getMessage());

        }
    }
}

