<?php

class Database {
    private $host = "localhost";
    private $dbname = "copa";
    private $user = "root";

    // ALTERE AQUI SE SUA SENHA FOR DIFERENTE
    private $pass = "alunolab";

    public function connect() {
        try {
            $conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->pass
            );

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conn;

        } catch (PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
    }
}
?>