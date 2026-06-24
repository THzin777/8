<?php require_once 'CalculadoraFinanceira.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 8 - Financeira</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #3F51B5; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; }
        .resultado { background: #e8eaf6; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 5px 0; }
    </style>
</head>
<body>
    <h2> Simulador de Parcelamento</h2>

    <form method="post">
        <label>Valor da Compra (R$):</label>
        <input type="number" step="0.01" min="0" name="valor" placeholder="Ex: 1500.00" required>

        <label>Número de Parcelas:</label>
        <input type="number" min="1" max="60" name="parcelas" placeholder="Ex: 12" required>

        <label>Taxa de Juros Mensal (%):</label>
        <input type="number" step="0.01" min="0" name="taxa" placeholder="Ex: 2.5 para 2,5% ao mês" required>

        <br>
        <button type="submit">Simular Parcelamento</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $calc = new CalculadoraFinanceira(
            $_POST['valor'],
            $_POST['parcelas'],
            $_POST['taxa']
        );

        echo $calc->exibirResumo();
    }
    ?>
</body>
</html>
