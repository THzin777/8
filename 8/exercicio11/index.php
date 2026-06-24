<?php require_once 'CalculadoraGeometrica.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 11 - Geometria</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, select { width: 100%; padding: 6px; margin: 4px 0 10px 0; box-sizing: border-box; }
        button { background: #795548; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 4px; }
        .resultado { background: #efebe9; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .resultado ul { list-style: none; padding: 0; }
        .resultado li { padding: 5px 0; }
        
        .campo { display: none; }
        .campo.ativo { display: block; }
    </style>
</head>
<body>
    <h2>📐 Calculadora Geométrica</h2>

    <form method="post">
        <label>Escolha a Figura:</label>
        <select name="figura" id="figura" onchange="mostrarCampos()">
            <option value="quadrado">⬛ Quadrado</option>
            <option value="retangulo">▬ Retângulo</option>
            <option value="circulo">🔵 Círculo</option>
        </select>

        
        <div class="campo ativo" id="campo-lado">
            <label>Lado (cm):</label>
            <input type="number" step="0.01" min="0" name="lado" placeholder="Ex: 5">
        </div>

        
        <div class="campo" id="campo-base">
            <label>Base (cm):</label>
            <input type="number" step="0.01" min="0" name="base" placeholder="Ex: 8">
        </div>
        <div class="campo" id="campo-altura">
            <label>Altura (cm):</label>
            <input type="number" step="0.01" min="0" name="altura" placeholder="Ex: 4">
        </div>

        
        <div class="campo" id="campo-raio">
            <label>Raio (cm):</label>
            <input type="number" step="0.01" min="0" name="raio" placeholder="Ex: 3">
        </div>

        <br>
        <button type="submit">Calcular Área</button>
    </form>

    
    <script>
        function mostrarCampos() {
            const figura = document.getElementById('figura').value;

            
            document.querySelectorAll('.campo').forEach(el => el.classList.remove('ativo'));

            
            if (figura === 'quadrado') {
                document.getElementById('campo-lado').classList.add('ativo');
            } else if (figura === 'retangulo') {
                document.getElementById('campo-base').classList.add('ativo');
                document.getElementById('campo-altura').classList.add('ativo');
            } else if (figura === 'circulo') {
                document.getElementById('campo-raio').classList.add('ativo');
            }
        }
    </script>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $figura = $_POST['figura'];

      
        $medidas = [];

        if ($figura == 'quadrado') {
            $medidas['lado'] = (float)($_POST['lado'] ?? 0);
        } elseif ($figura == 'retangulo') {
            $medidas['base']   = (float)($_POST['base'] ?? 0);
            $medidas['altura'] = (float)($_POST['altura'] ?? 0);
        } elseif ($figura == 'circulo') {
            $medidas['raio'] = (float)($_POST['raio'] ?? 0);
        }

        $calc = new CalculadoraGeometrica($figura, $medidas);
        echo $calc->exibirResultado();
    }
    ?>
</body>
</html>
