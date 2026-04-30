<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Jogador</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>Editar Jogador</h1>

    <form method="POST" action="index.php?acao=atualizar_jogador">
        <input type="hidden" name="id" value="<?= $dados['id'] ?>">
        <input type="hidden" name="selecao_id" value="<?= $dados['selecao_id'] ?>">

        <input name="nome" value="<?= $dados['nome'] ?>" required>
        <input name="posicao" value="<?= $dados['posicao'] ?>" required>
        <input name="numero" type="number" value="<?= $dados['numero'] ?>" required>

        <button>Atualizar</button>
    </form>

</div>
</body>
</html>