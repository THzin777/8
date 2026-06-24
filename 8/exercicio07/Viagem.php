<?php


class Viagem {
    private string $origem;
    private string $destino;
    private float $distanciaKm;
    private float $tempoEstimadoHoras;
    private string $tipoVeiculo;
    private float $consumoKmL; 

    public function __construct($origem, $destino, $distancia, $tempo, $tipoVeiculo, $consumo) {
        $this->origem               = $origem;
        $this->destino              = $destino;
        $this->distanciaKm          = (float)$distancia;
        $this->tempoEstimadoHoras   = (float)$tempo;
        $this->tipoVeiculo          = $tipoVeiculo;
        $this->consumoKmL           = (float)$consumo;
    }

  
    public function calcularVelocidadeMedia(): float {
        if ($this->tempoEstimadoHoras <= 0) return 0;
        return $this->distanciaKm / $this->tempoEstimadoHoras;
    }

    public function calcularConsumoTotal(): float {
        if ($this->consumoKmL <= 0) return 0;
        return $this->distanciaKm / $this->consumoKmL;
    }

  
    public function calcularCustoViagem(float $precoCombustivel): float {
        return $this->calcularConsumoTotal() * $precoCombustivel;
    }

    public function exibirResumo(float $precoCombustivel): string {
        $velMedia  = number_format($this->calcularVelocidadeMedia(), 1, ',', '.');
        $consumo   = number_format($this->calcularConsumoTotal(), 2, ',', '.');
        $custo     = number_format($this->calcularCustoViagem($precoCombustivel), 2, ',', '.');
        $distancia = number_format($this->distanciaKm, 0, ',', '.');

    
        $horas   = floor($this->tempoEstimadoHoras);
        $minutos = round(($this->tempoEstimadoHoras - $horas) * 60);
        $tempoFormatado = "{$horas}h {$minutos}min";

        return "
        <div class='resultado'>
            <h3> Resumo da Viagem</h3>
            <ul>
                <li> Origem: {$this->origem}</li>
                <li> Destino: {$this->destino}</li>
                <li> Veículo: {$this->tipoVeiculo}</li>
                <hr>
                <li>Distância: {$distancia} km</li>
                <li>Tempo estimado: {$tempoFormatado}</li>
                <li><strong>Velocidade média: {$velMedia} km/h</strong></li>
                <li><strong>Consumo estimado: {$consumo} litros</strong></li>
                <li><strong>💸 Custo total com combustível: R$ {$custo}</strong></li>
            </ul>
        </div>
        ";
    }
}
?>
