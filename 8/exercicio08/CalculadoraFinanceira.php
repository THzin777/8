<?php

class CalculadoraFinanceira {
    private float $valorCompra;
    private int $numeroParcelas;
    private float $taxaJurosMensal; 

    public function __construct($valor, $parcelas, $taxa) {
        $this->valorCompra      = (float)$valor;
        $this->numeroParcelas   = (int)$parcelas;
     
        $this->taxaJurosMensal  = (float)$taxa / 100;
    }

   
    public function calcularParcela(): float {
        $taxa = $this->taxaJurosMensal;
        $n    = $this->numeroParcelas;
        $pv   = $this->valorCompra;

       
        if ($taxa == 0) {
            return $pv / $n;
        }

        
        $parcela = $pv * ($taxa * pow(1 + $taxa, $n)) / (pow(1 + $taxa, $n) - 1);
        return $parcela;
    }

    public function calcularTotalPagar(): float {
        return $this->calcularParcela() * $this->numeroParcelas;
    }

   
    public function calcularJurosPagos(): float {
        return $this->calcularTotalPagar() - $this->valorCompra;
    }

    public function exibirResumo(): string {
        $parcela  = number_format($this->calcularParcela(), 2, ',', '.');
        $total    = number_format($this->calcularTotalPagar(), 2, ',', '.');
        $juros    = number_format($this->calcularJurosPagos(), 2, ',', '.');
        $original = number_format($this->valorCompra, 2, ',', '.');
        $taxaFmt  = number_format($this->taxaJurosMensal * 100, 2, ',', '.');

        return "
        <div class='resultado'>
            <h3>Simulação de Parcelamento</h3>
            <ul>
                <li>Valor da compra: R$ {$original}</li>
                <li>Número de parcelas: {$this->numeroParcelas}x</li>
                <li>Taxa de juros: {$taxaFmt}% ao mês</li>
                <hr>
                <li><strong>Valor de cada parcela: R$ {$parcela}</strong></li>
                <li><strong>Total a pagar: R$ {$total}</strong></li>
                <li style='color:red'><strong> Juros pagos: R$ {$juros}</strong></li>
            </ul>
        </div>
        ";
    }
}
?>
