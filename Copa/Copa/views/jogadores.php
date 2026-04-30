<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Jogadores</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>Elenco da Seleção</h1>

    <form method="POST" action="index.php?acao=salvar_jogador">
        <input type="hidden" name="selecao_id" value="<?= $_GET['selecao_id'] ?>">
        <input name="nome" placeholder="Nome do jogador" required>
        <input name="posicao" placeholder="Posição" required>
        <input name="numero" type="number" placeholder="Número" required>
        <button type="submit">Adicionar</button>
    </form>

    <hr>

    <table border="1" cellpadding="10">
        <tr>
            <th>Imagem</th>
            <th>Nome</th>
            <th>Posição</th>
            <th>Número</th>
            <th>Ações</th>
        </tr>

        <?php while($j = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td>
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($j['nome']) ?>&background=1B5E20&color=fff&size=64"
                     width="50"
                     height="50"
                     style="border-radius:50%;">
            </td>
            <td><?= $j['nome'] ?></td>
            <td><?= $j['posicao'] ?></td>
            <td><?= $j['numero'] ?></td>
            <td>
                <a href="index.php?acao=editar_jogador&id=<?= $j['id'] ?>">Editar</a> |
                <a href="index.php?acao=excluir_jogador&id=<?= $j['id'] ?>&selecao_id=<?= $_GET['selecao_id'] ?>">Excluir</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="index.php">⬅ Voltar</a>

</div>
</body>
</html>