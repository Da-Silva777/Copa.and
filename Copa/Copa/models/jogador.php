<?php

require_once __DIR__ . '/../config/database.php';

class Jogador {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function create($selecao_id, $nome, $posicao, $numero) {
        $sql = $this->conn->prepare(
            "INSERT INTO jogadores (selecao_id, nome, posicao, numero) VALUES (?, ?, ?, ?)"
        );
        return $sql->execute([$selecao_id, $nome, $posicao, $numero]);
    }

    public function readBySelecao($selecao_id) {
        $sql = $this->conn->prepare("SELECT * FROM jogadores WHERE selecao_id = ?");
        $sql->execute([$selecao_id]);
        return $sql;
    }

    public function find($id) {
        $sql = $this->conn->prepare("SELECT * FROM jogadores WHERE id = ?");
        $sql->execute([$id]);
        return $sql;
    }

    public function update($id, $nome, $posicao, $numero) {
        $sql = $this->conn->prepare(
            "UPDATE jogadores SET nome=?, posicao=?, numero=? WHERE id=?"
        );
        return $sql->execute([$nome, $posicao, $numero, $id]);
    }

    public function delete($id) {
        $sql = $this->conn->prepare("DELETE FROM jogadores WHERE id = ?");
        return $sql->execute([$id]);
    }
}
?>