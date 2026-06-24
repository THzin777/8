<?php require_once 'Pessoa.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 9 - IMC</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #607D8B; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; }
        .resultado { background: #eceff1; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 5px 0; }
    </style>
</head>
<body>
    <h2> Calculadora de IMC</h2>

    <form method="post">
        <label>Nome:</label>
        <input type="text" name="nome" placeholder="Ex: Maria Santos" required>

        <label>Peso (kg):</label>
        <input type="number" step="0.1" min="1" name="peso" placeholder="Ex: 70.5" required>

        <label>Altura (metros):</label>
        <input type="number" step="0.01" min="0.5" max="2.5" name="altura" placeholder="Ex: 1.70" required>

        <br>
        <button type="submit">Calcular IMC</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $pessoa = new Pessoa(
            $_POST['nome'],
            $_POST['peso'],
            $_POST['altura']
        );

        echo $pessoa->exibirResultado();
    }
    ?>
</body>
</html>
