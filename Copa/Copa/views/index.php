<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Copa do Mundo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php
function bandeira($pais){
    $mapa = [
        "brasil" => "🇧🇷 [BRA]",
        "argentina" => "🇦🇷 [ARG]",
        "frança" => "🇫🇷 [FRA]",
        "franca" => "🇫🇷 [FRA]",
        "alemanha" => "🇩🇪 [GER]",
        "espanha" => "🇪🇸 [ESP]",
        "portugal" => "🇵🇹 [POR]",
        "inglaterra" => "🏴 [ENG]",
        "italia" => "🇮🇹 [ITA]",
        "itália" => "🇮🇹 [ITA]",
        "uruguai" => "🇺🇾 [URU]",
        "holanda" => "🇳🇱 [NED]",
        "croacia" => "🇭🇷 [CRO]",
        "croácia" => "🇭🇷 [CRO]",
        "mexico" => "🇲🇽 [MEX]",
        "méxico" => "🇲🇽 [MEX]",
        "japao" => "🇯🇵 [JPN]",
        "japão" => "🇯🇵 [JPN]",
        "eua" => "🇺🇸 [USA]"
    ];

    $pais = strtolower(trim($pais));
    return $mapa[$pais] ?? "🌍 [???]";
}
?>

    <h1>🏆 Sistema Copa do Mundo</h1>

    <form method="POST" action="index.php?acao=salvar">
        <input type="text" name="nome" placeholder="Nome da seleção" required>
        <input type="text" name="grupo" placeholder="Grupo" required>
        <input type="number" name="titulos" placeholder="Títulos" required>

        <input type="hidden" name="bandeira" id="bandeiraInput">

        <button type="submit">Salvar</button>
    </form>

    <hr>

    <table border="1" cellpadding="10">
        <tr>
            <th>Bandeira</th>
            <th>Nome</th>
            <th>Grupo</th>
            <th>Títulos</th>
            <th>Ações</th>
        </tr>

        <?php while($s = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td style="font-size:20px; font-weight:bold; color:#0d47a1;">
                <?= $s['bandeira'] ?>
            </td>
            <td><?= $s['nome'] ?></td>
            <td><?= $s['grupo'] ?></td>
            <td><?= $s['titulos'] ?></td>
            <td>
                <a href="index.php?acao=editar&id=<?= $s['id'] ?>">Editar</a> |
                <a href="index.php?acao=excluir&id=<?= $s['id'] ?>">Excluir</a> |
                <a href="index.php?acao=jogadores&selecao_id=<?= $s['id'] ?>">Jogadores</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

<script>
const mapa = {
    "brasil": "🇧🇷 [BRA]",
    "argentina": "🇦🇷 [ARG]",
    "frança": "🇫🇷 [FRA]",
    "franca": "🇫🇷 [FRA]",
    "alemanha": "🇩🇪 [GER]",
    "espanha": "🇪🇸 [ESP]",
    "portugal": "🇵🇹 [POR]",
    "inglaterra": "🏴 [ENG]",
    "italia": "🇮🇹 [ITA]",
    "itália": "🇮🇹 [ITA]",
    "uruguai": "🇺🇾 [URU]",
    "holanda": "🇳🇱 [NED]",
    "croacia": "🇭🇷 [CRO]",
    "croácia": "🇭🇷 [CRO]",
    "mexico": "🇲🇽 [MEX]",
    "méxico": "🇲🇽 [MEX]",
    "japao": "🇯🇵 [JPN]",
    "japão": "🇯🇵 [JPN]",
    "eua": "🇺🇸 [USA]"
};

document.querySelector("form").addEventListener("submit", function(){
    let nome = document.querySelector("input[name='nome']").value.toLowerCase().trim();
    document.getElementById("bandeiraInput").value = mapa[nome] || "🌍 [???]";
});
</script>

</body>
</html>