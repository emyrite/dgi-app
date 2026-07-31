<?php
// Configuration de la base de données pour DGI App

class Database {
    private $host = 'localhost';
    private $db_name = 'dgi_db';
    private $username = 'root';
    private $password = '';
    private $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new \mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->db_name
            );
            if ($this->conn->connect_error) {
                throw new \Exception('Erreur de connexion: ' . $this->conn->connect_error);
            }
        } catch (\Exception $exception) {
            echo $exception->getMessage();
        }
        return $this->conn;
    }
} 