<?php require_once 'Pedido.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 3 - Pedido</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, select { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #2196F3; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; }
        .resultado { background: #e8f4fd; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 5px 0; }
        hr { border: 1px solid #ccc; }
    </style>
</head>
<body>
    <h2>🛍️ Calculadora de Pedido</h2>

    <form method="post">
        <label>Nome do Produto:</label>
        <input type="text" name="produto" placeholder="Ex: Notebook Gamer" required>

        <label>Quantidade:</label>
        <input type="number" min="1" name="qtd" value="1" required>

        <label>Preço Unitário (R$):</label>
        <input type="number" step="0.01" min="0" name="preco" required>

    
        <label>Tipo de Cliente:</label>
        <select name="tipo">
            <option value="normal">Normal</option>
            <option value="premium">⭐ Premium (10% desconto)</option>
        </select>

        <br>
        <button type="submit">Calcular Pedido</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $pedido = new Pedido(
            $_POST['produto'],
            (int)$_POST['qtd'],
            (float)$_POST['preco'],
            $_POST['tipo']
        );

        echo $pedido->exibirPedido();
    }
    ?>
</body>
</html>
