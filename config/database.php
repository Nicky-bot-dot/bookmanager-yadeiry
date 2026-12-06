<?php

class Database
{
    private $host = "sql310.infinityfree.com";
    private $dbname = "if0_43624324_dblibreria";
    private $user = "if0_43624324";
    private $password = "dG15nuHbgK";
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

