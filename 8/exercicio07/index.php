<?php require_once 'Viagem.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 7 - Viagem</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, select { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #E91E63; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; }
        .resultado { background: #fce4ec; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 5px 0; }
    </style>
</head>
<body>
    <h2> Planejador de Viagem</h2>

    <form method="post">
        <label>Cidade de Origem:</label>
        <input type="text" name="origem" placeholder="Ex: Porto Alegre" required>

        <label>Cidade de Destino:</label>
        <input type="text" name="destino" placeholder="Ex: Florianópolis" required>

        <label>Distância (km):</label>
        <input type="number" step="0.1" min="1" name="distancia" required>

        <label>Tempo Estimado (horas):</label>
        <input type="number" step="0.5" min="0.5" name="tempo" placeholder="Ex: 2.5 = 2h30min" required>

        <label>Tipo de Veículo:</label>
        <input type="text" name="veiculo" placeholder="Ex: Carro Popular" required>

        <label>Consumo do Veículo (km/l):</label>
        <input type="number" step="0.1" min="1" name="consumo" placeholder="Ex: 12.5" required>

        <label>Preço do Combustível (R$/litro):</label>
        <input type="number" step="0.01" min="0" name="preco" placeholder="Ex: 5.89" required>

        <br>
        <button type="submit">Planejar Viagem</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $viagem = new Viagem(
            $_POST['origem'],
            $_POST['destino'],
            $_POST['distancia'],
            $_POST['tempo'],
            $_POST['veiculo'],
            $_POST['consumo']
        );

        echo $viagem->exibirResumo((float)$_POST['preco']);
    }
    ?>
</body>
</html>
