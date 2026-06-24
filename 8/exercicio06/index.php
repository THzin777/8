<?php require_once 'ConversorMoeda.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 6 - Conversor</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, select { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #00796B; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; }
        .resultado { background: #e0f2f1; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 5px 0; }
        small { color: gray; }
    </style>
</head>
<body>
    <h2> Conversor de Moeda</h2>
    <small>* Coloque a cotação atual manualmente (seria legal ter uma API aqui mas tá bom)</small>
    <br><br>

    <form method="post">
        <label>Valor em Reais (R$):</label>
        <input type="number" step="0.01" min="0" name="valor" placeholder="Ex: 1000.00" required>

        <label>Converter para:</label>
        <select name="moeda">
            <option value="USD">🇺🇸 Dólar Americano (USD)</option>
            <option value="EUR">🇪🇺 Euro (EUR)</option>
        </select>

        <label>Cotação atual (R$ por unidade da moeda):</label>
        <input type="number" step="0.01" min="0.01" name="cotacao" placeholder="Ex: 5.20" required>

        <br>
        <button type="submit">Converter</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $conversor = new ConversorMoeda(
            $_POST['valor'],
            $_POST['moeda'],
            $_POST['cotacao']
        );

        echo $conversor->exibirConversao();
    }
    ?>
</body>
</html>
