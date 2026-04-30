<?php

require_once __DIR__ . '/../config/database.php';

class Selecao {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function create($nome, $grupo, $titulos, $bandeira) {
        $sql = $this->conn->prepare(
            "INSERT INTO selecoes (nome, grupo, titulos, bandeira) VALUES (?, ?, ?, ?)"
        );
        return $sql->execute([$nome, $grupo, $titulos, $bandeira]);
    }

    public function read() {
        $sql = $this->conn->prepare("SELECT * FROM selecoes");
        $sql->execute();
        return $sql;
    }

    public function find($id) {
        $sql = $this->conn->prepare("SELECT * FROM selecoes WHERE id = ?");
        $sql->execute([$id]);
        return $sql;
    }

    public function update($id, $nome, $grupo, $titulos, $bandeira) {
        // A ordem aqui deve ser: nome, grupo, titulos, bandeira e POR ÚLTIMO o id (do WHERE)
        $sql = $this->conn->prepare(
            "UPDATE selecoes SET nome=?, grupo=?, titulos=?, bandeira=? WHERE id=?"
        );
        return $sql->execute([$nome, $grupo, $titulos, $bandeira, $id]);
    }

    public function delete($id) {
        // Deleta dependências primeiro para evitar erro de Foreign Key
        $sql1 = $this->conn->prepare("DELETE FROM jogadores WHERE selecao_id = ?");
        $sql1->execute([$id]);

        $sql2 = $this->conn->prepare("DELETE FROM selecoes WHERE id = ?");
        return $sql2->execute([$id]);
    }
}