<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../controllers/SelecaoController.php';
require_once __DIR__ . '/../controllers/JogadorController.php';

$acao = $_GET['acao'] ?? 'listar';

switch($acao){

    case 'salvar':
        (new SelecaoController())->salvar();
        break;

    case 'editar':
        (new SelecaoController())->editar();
        break;

    case 'atualizar':
        (new SelecaoController())->atualizar();
        break;

    case 'excluir':
        (new SelecaoController())->excluir();
        break;

    case 'jogadores':
        (new JogadorController())->listar();
        break;

    case 'salvar_jogador':
        (new JogadorController())->salvar();
        break;

    case 'editar_jogador':
        (new JogadorController())->editar();
        break;

    case 'atualizar_jogador':
        (new JogadorController())->atualizar();
        break;

    case 'excluir_jogador':
        (new JogadorController())->excluir();
        break;

    default:
        (new SelecaoController())->listar();
        break;
}
?>

