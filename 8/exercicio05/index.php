<?php require_once 'Produto.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 5 - Estoque</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, select { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #9C27B0; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; }
        .resultado { background: #f3e5f5; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 5px 0; }
        .msg { padding: 10px; border-radius: 4px; margin: 10px 0; background: #e8f5e9; }
    </style>
</head>
<body>
    <h2> Controle de Estoque</h2>

    <form method="post">
        <label>Nome do Produto:</label>
        <input type="text" name="nome" placeholder="Ex: Caneta Azul" required>

        <label>Estoque Inicial (unidades):</label>
        <input type="number" min="0" name="estoque" value="0" required>

        <label>Valor Unitário (R$):</label>
        <input type="number" step="0.01" min="0" name="valor" required>

        <label>Operação:</label>
        <select name="operacao">
            <option value="consulta"> Apenas Consultar</option>
            <option value="entrada"> Entrada no Estoque</option>
            <option value="saida"> Saída do Estoque</option>
        </select>

        <label>Quantidade para movimentação:</label>
        <input type="number" min="0" name="qtd_mov" value="0">

        <br>
        <button type="submit">Executar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $produto = new Produto(
            $_POST['nome'],
            (int)$_POST['estoque'],
            (float)$_POST['valor']
        );

        $operacao = $_POST['operacao'];
        $qtdMov   = (int)$_POST['qtd_mov'];

      
        if ($operacao == 'entrada') {
            $produto->entradaEstoque($qtdMov);
            echo "<div class='msg'>" . $produto->getMensagem() . "</div>";
        } elseif ($operacao == 'saida') {
            $produto->saidaEstoque($qtdMov);
            echo "<div class='msg'>" . $produto->getMensagem() . "</div>";
        }

        echo $produto->exibirEstoque();
    }
    ?>
</body>
</html>
