<?php require_once 'Aluno.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 2 - Calculo de Media</title>
 
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        button:hover { background: #45a049; }
        .resultado { background: #f0f0f0; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 4px 0; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <h2> Boletim do Aluno</h2>

    <form method="post">
        <label>Nome do Aluno:</label>
        <input type="text" name="nome" placeholder="Ex: João Silva" required>

        <label>Disciplina:</label>
        <input type="text" name="disciplina" placeholder="Ex: Matemática" required>

        <label>Nota 1 (0 a 10):</label>
        <input type="number" step="0.1" min="0" max="10" name="nota1" required>

        <label>Nota 2 (0 a 10):</label>
        <input type="number" step="0.1" min="0" max="10" name="nota2" required>

        <label>Nota 3 (0 a 10):</label>
        <input type="number" step="0.1" min="0" max="10" name="nota3" required>

        <br>
        <button type="submit">Calcular Média</button>
    </form>

    <?php
   
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $aluno = new Aluno(
            $_POST['nome'],
            $_POST['disciplina'],
            (float)$_POST['nota1'],
            (float)$_POST['nota2'],
            (float)$_POST['nota3']
        );

        echo $aluno->exibirResultado();
    }
    ?>
</body>
</html>
