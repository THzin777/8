<?php

class Pessoa {
    private string $nome;
    private float $peso;   
    private float $altura;
    public function __construct($nome, $peso, $altura) {
        $this->nome   = $nome;
        $this->peso   = (float)$peso;
        $this->altura = (float)$altura;
    }

   
    public function calcularIMC(): float {
        if ($this->altura <= 0) return 0;
        return $this->peso / ($this->altura * $this->altura);
    }

    
    public function getClassificacao(): string {
        $imc = $this->calcularIMC();

        if ($imc < 18.5) {
            return "😟 Abaixo do peso";
        } elseif ($imc < 25.0) {
            return "😊 Peso normal";
        } elseif ($imc < 30.0) {
            return "😐 Sobrepeso";
        } elseif ($imc < 35.0) {
            return "⚠️ Obesidade Grau I";
        } elseif ($imc < 40.0) {
            return "⚠️ Obesidade Grau II";
        } else {
            return "🚨 Obesidade Grau III (mórbida)";
        }
    }

    public function exibirResultado(): string {
        $imc            = number_format($this->calcularIMC(), 2, ',', '.');
        $classificacao  = $this->getClassificacao();
        $pesoFmt        = number_format($this->peso, 1, ',', '.');
        $alturaFmt      = number_format($this->altura, 2, ',', '.');

        return "
        <div class='resultado'>
            <h3> Resultado de {$this->nome}</h3>
            <ul>
                <li>Peso: {$pesoFmt} kg</li>
                <li>Altura: {$alturaFmt} m</li>
                <hr>
                <li><strong>IMC: {$imc}</strong></li>
                <li><strong>Classificação: {$classificacao}</strong></li>
            </ul>
            <small style='color:gray'>* Consulte sempre um médico ou nutricionista!</small>
        </div>
        ";
    }
}
?>
