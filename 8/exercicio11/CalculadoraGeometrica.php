<?php


class CalculadoraGeometrica {
    private string $figura;
  
    private array $medidas;

    public function __construct($figura, array $medidas) {
        $this->figura  = strtolower($figura);
        $this->medidas = $medidas;
    }

   
    public function calcularArea(): float {
        switch ($this->figura) {
            case 'quadrado':
                
                $lado = $this->medidas['lado'] ?? 0;
                return $lado * $lado;

            case 'retangulo':
                
                $base   = $this->medidas['base'] ?? 0;
                $altura = $this->medidas['altura'] ?? 0;
                return $base * $altura;

            case 'circulo':
             
                $raio = $this->medidas['raio'] ?? 0;
                return M_PI * $raio * $raio;

            default:
                return 0;
        }
    }

    public function getNomeFigura(): string {
        
        $nomes = [
            'quadrado'  => 'Quadrado',
            'retangulo' => 'Retângulo',
            'circulo'   => 'Círculo'
        ];
        return $nomes[$this->figura] ?? ucfirst($this->figura);
    }

    private function getMedidasTexto(): string {
        
        switch ($this->figura) {
            case 'quadrado':
                return "Lado: " . number_format($this->medidas['lado'], 2, ',', '.') . " cm";
            case 'retangulo':
                return "Base: " . number_format($this->medidas['base'], 2, ',', '.') . " cm | Altura: " . number_format($this->medidas['altura'], 2, ',', '.') . " cm";
            case 'circulo':
                return "Raio: " . number_format($this->medidas['raio'], 2, ',', '.') . " cm";
            default:
                return "";
        }
    }

    private function getEmoji(): string {
        $emojis = [
            'quadrado'  => '⬛',
            'retangulo' => '▬',
            'circulo'   => '🔵'
        ];
        return $emojis[$this->figura] ?? '📐';
    }

    public function exibirResultado(): string {
        $area    = number_format($this->calcularArea(), 2, ',', '.');
        $nome    = $this->getNomeFigura();
        $medidas = $this->getMedidasTexto();
        $emoji   = $this->getEmoji();

        return "
        <div class='resultado'>
            <h3>{$emoji} Resultado: {$nome}</h3>
            <ul>
                <li>Figura: {$nome}</li>
                <li>Medidas: {$medidas}</li>
                <hr>
                <li><strong>📐 Área: {$area} cm²</strong></li>
            </ul>
        </div>
        ";
    }
}
?>
