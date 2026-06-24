<?php


class Aluno {
    private string $nome;
    private string $disciplina;
    private float $nota1;
    private float $nota2;
    private float $nota3;

    public function __construct($nome, $disciplina, $nota1, $nota2, $nota3) {
        $this->nome = $nome;
        $this->disciplina = $disciplina;
        
        $this->nota1 = $this->validarNota($nota1);
        $this->nota2 = $this->validarNota($nota2);
        $this->nota3 = $this->validarNota($nota3);
    }

    
    private function validarNota(float $nota): float {
        if ($nota < 0) return 0;
        if ($nota > 10) return 10;
        return $nota;
    }

    public function calcularMedia(): float {
      
        return ($this->nota1 + $this->nota2 + $this->nota3) / 3;
    }

    public function getStatus(): string {
        $media = $this->calcularMedia();

   
        if ($media >= 7.0) {
            return "✅ APROVADO";
        } elseif ($media >= 5.0) {
            return "⚠️ RECUPERAÇÃO";
        } else {
            return "❌ REPROVADO";
        }
    }

    public function exibirResultado(): string {
        $media = $this->calcularMedia();
        $status = $this->getStatus();

        return "
        <div class='resultado'>
            <h3>Resultado de {$this->nome}</h3>
            <ul>
                <li>Disciplina: {$this->disciplina}</li>
                <li>Nota 1: " . number_format($this->nota1, 1, ',', '.') . "</li>
                <li>Nota 2: " . number_format($this->nota2, 1, ',', '.') . "</li>
                <li>Nota 3: " . number_format($this->nota3, 1, ',', '.') . "</li>
                <li><strong>Média: " . number_format($media, 2, ',', '.') . "</strong></li>
                <li><strong>Status: {$status}</strong></li>
            </ul>
        </div>
        ";
    }
}
?>
