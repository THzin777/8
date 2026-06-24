<?php require_once 'ReservaHotel.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 10 - Hotel</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, select { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #FF9800; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; }
        .resultado { background: #fff8e1; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 5px 0; }
        .tabela-precos { background: #f5f5f5; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 0.9em; }
    </style>
</head>
<body>
    <h2> Reserva de Hotel</h2>

  
    <div class="tabela-precos">
        <strong>Tabela de Preços:</strong><br>
         Quarto Simples: R$ 120,00/noite<br>
         Quarto Luxo: R$ 200,00/noite<br>
         Suíte: R$ 350,00/noite<br>
        <em>10% de desconto para mais de 5 noites!</em>
    </div>

    <form method="post">
        <label>Nome do Hóspede:</label>
        <input type="text" name="hospede" placeholder="Ex: Carlos Oliveira" required>

        <label>Tipo de Quarto:</label>
        <select name="tipo">
            <option value="simples"> Simples (R$ 120,00)</option>
            <option value="luxo"> Luxo (R$ 200,00)</option>
            <option value="suite"> Suíte (R$ 350,00)</option>
        </select>

        <label>Número de Noites:</label>
        <input type="number" min="1" name="noites" value="1" required>

        <br>
        <button type="submit">Fazer Reserva</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $reserva = new ReservaHotel(
            $_POST['hospede'],
            (int)$_POST['noites'],
            $_POST['tipo']
        );

        echo $reserva->exibirReserva();
    }
    ?>
</body>
</html>
