<?php

require_once __DIR__ . '/../models/selecao.php';

class SelecaoController {
    private $model;

    public function __construct() {
        $this->model = new Selecao();
    }

    public function listar() {
        $stmt = $this->model->read();
        require __DIR__ . '/../views/index.php';
    }

    public function salvar() {
        $nome     = $_POST['nome'] ?? '';
        $grupo    = $_POST['grupo'] ?? '';
        $titulos  = $_POST['titulos'] ?? 0;
        $bandeira = $_POST['bandeira'] ?? '';

        if (empty($bandeira)) {
            die("Erro: campo bandeira é obrigatório.");
        }

        $this->model->create($nome, $grupo, $titulos, $bandeira);

        header("Location: index.php");
        exit();
    }

    public function editar() {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $stmt = $this->model->find($id);
            $selecao = $stmt->fetch(PDO::FETCH_ASSOC);

            require __DIR__ . '/../views/edit.php';
        } else {
            header("Location: index.php");
            exit();
        }
    }

    public function atualizar() {
        $id       = $_POST['id'] ?? null;
        $nome     = $_POST['nome'] ?? '';
        $grupo    = $_POST['grupo'] ?? '';
        $titulos  = $_POST['titulos'] ?? 0;
        $bandeira = $_POST['bandeira'] ?? '';

        if (empty($bandeira)) {
            die("Erro: campo bandeira não enviado.");
        }

        $this->model->update($id, $nome, $grupo, $titulos, $bandeira);

        header("Location: index.php");
        exit();
    }

    public function excluir() {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->model->delete($id);
        }

        header("Location: index.php");
        exit();
    }
}