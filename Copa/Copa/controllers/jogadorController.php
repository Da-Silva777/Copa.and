<?php

require_once __DIR__ . '/../models/jogador.php';

class JogadorController {

    public function listar() {
        $jogador = new Jogador();
        $stmt = $jogador->readBySelecao($_GET['selecao_id']);
        require __DIR__ . '/../views/jogadores.php';
    }

    public function salvar() {
        $jogador = new Jogador();

        $jogador->create(
            $_POST['selecao_id'],
            $_POST['nome'],
            $_POST['posicao'],
            $_POST['numero']
        );

        header("Location: /index.php?acao=jogadores&selecao_id=" . $_POST['selecao_id']);
    }

    public function editar() {
        $jogador = new Jogador();
        $stmt = $jogador->find($_GET['id']);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        require __DIR__ . '/../views/edit_jogador.php';
    }

    public function atualizar() {
        $jogador = new Jogador();

        $jogador->update(
            $_POST['id'],
            $_POST['nome'],
            $_POST['posicao'],
            $_POST['numero']
        );

        header("Location: /index.php?acao=jogadores&selecao_id=" . $_POST['selecao_id']);
    }

    public function excluir() {
        $jogador = new Jogador();
        $jogador->delete($_GET['id']);

        header("Location: /index.php?acao=jogadores&selecao_id=" . $_GET['selecao_id']);
    }
}
?>