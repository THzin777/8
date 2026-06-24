<?php require_once 'Carro.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 4 - Carro</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, select { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #FF5722; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; }
        .resultado { background: #fff3e0; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 5px 0; }
    </style>
</head>
<body>
    <h2>Calculadora de Autonomia</h2>

    <form method="post">
        <label>Modelo do Carro:</label>
        <input type="text" name="modelo" placeholder="Ex: Gol 1.0" required>

        <label>Tipo de Combustível:</label>
        <select name="combustivel">
            <option value="gasolina">⛽ Gasolina</option>
            <option value="etanol">🌿 Etanol</option>
        </select>

        <label>Capacidade do Tanque (litros):</label>
        <input type="number" step="0.1" min="1" name="tanque" placeholder="Ex: 45" required>

        <label>Consumo médio (km/l):</label>
        <input type="number" step="0.1" min="1" name="consumo" placeholder="Ex: 12.5" required>

        <label>Km rodados desde a última revisão:</label>
        <input type="number" min="0" name="km" placeholder="Ex: 8500" required>

        <label>Preço do Combustível (R$/litro):</label>
        <input type="number" step="0.01" min="0" name="preco" placeholder="Ex: 5.89" required>

        <br>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $carro = new Carro(
            $_POST['modelo'],
            $_POST['combustivel'],
            (float)$_POST['tanque'],
            (float)$_POST['consumo'],
            (float)$_POST['km']
        );

        echo $carro->exibirInfo((float)$_POST['preco']);
    }
    ?>
</body>
</html>
