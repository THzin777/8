<?php


class Carro {
    private string $modelo;
    private string $combustivel; 
    private float $tanque;      
    private float $consumo;     
    private float $kmRodados;    

    
    const KM_REVISAO = 10000;

    public function __construct($modelo, $combustivel, $tanque, $consumo, $kmRodados) {
        $this->modelo      = $modelo;
        $this->combustivel = strtolower($combustivel);
        $this->tanque      = $tanque;
        $this->consumo     = $consumo;
        $this->kmRodados   = $kmRodados;
    }

  
    public function calcularAutonomia(): float {
        return $this->tanque * $this->consumo;
    }

    public function calcularCustoPorKm(float $precoCombustivel): float {
        if ($this->consumo == 0) return 0;
        return $precoCombustivel / $this->consumo;
    }

    
    public function precisaRevisao(): bool {
        return $this->kmRodados >= self::KM_REVISAO;
    }

    public function getMensagemRevisao(): string {
        if ($this->precisaRevisao()) {
            return "🔧 ATENÇÃO: Levar na oficina! ({$this->kmRodados} km rodados)";
        } else {
            $faltam = self::KM_REVISAO - $this->kmRodados;
            return "✅ Ok! Próxima revisão em {$faltam} km";
        }
    }

    public function exibirInfo(float $precoCombustivel): string {
        $autonomia  = number_format($this->calcularAutonomia(), 1, ',', '.');
        $custoPorKm = number_format($this->calcularCustoPorKm($precoCombustivel), 3, ',', '.');
        $preco      = number_format($precoCombustivel, 2, ',', '.');

        return "
        <div class='resultado'>
            <h3>🚗 Info do Carro: {$this->modelo}</h3>
            <ul>
                <li>Combustível: {$this->combustivel}</li>
                <li>Tanque: {$this->tanque} litros</li>
                <li>Consumo: {$this->consumo} km/l</li>
                <li>Preço do combustível: R$ {$preco}/l</li>
                <hr>
                <li><strong>Autonomia: {$autonomia} km</strong></li>
                <li><strong>Custo por km: R$ {$custoPorKm}</strong></li>
                <li><strong>Revisão: {$this->getMensagemRevisao()}</strong></li>
            </ul>
        </div>
        ";
    }
}
?>
