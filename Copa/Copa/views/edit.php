<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Seleção</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>Editar Seleção</h1>

    <form method="POST" action="index.php?acao=atualizar">
        <input type="hidden" name="id" value="<?= $selecao['id'] ?>">

        <label>Nome:</label>
        <input type="text" name="nome" value="<?= $selecao['nome'] ?>" required>

        <label>Grupo:</label>
        <input type="text" name="grupo" value="<?= $selecao['grupo'] ?>" required>

        <label>Títulos:</label>
        <input type="number" name="titulos" value="<?= $selecao['titulos'] ?>" required>

        <label>Bandeira:</label>
        <input type="text" name="bandeira" value="<?= $selecao['bandeira'] ?>" required>

        <button type="submit">Atualizar</button>
    </form>

    <br>
    <a href="index.php">⬅ Voltar</a>

</div>
</body>
</html>