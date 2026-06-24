<?php

class Pedido {
    private string $produto;
    private int $quantidade;
    private float $precoUnitario;
    private string $tipoCliente; 

 
    const DESCONTO_PREMIUM = 0.10; 
    const TAXA_IMPOSTO = 0.08;     

    public function __construct($produto, $quantidade, $precoUnitario, $tipoCliente) {
        $this->produto = $produto;
        $this->quantidade = $quantidade;
        $this->precoUnitario = $precoUnitario;
        
        $this->tipoCliente = strtolower($tipoCliente);
    }

    public function calcularTotalBruto(): float {
        return $this->quantidade * $this->precoUnitario;
    }

    public function calcularDesconto(): float {

        if ($this->tipoCliente == 'premium') {
            return $this->calcularTotalBruto() * self::DESCONTO_PREMIUM;
        }
        return 0.0;
    }

    public function calcularImposto(): float {

        $totalComDesconto = $this->calcularTotalBruto() - $this->calcularDesconto();
        return $totalComDesconto * self::TAXA_IMPOSTO;
    }

    public function calcularTotalFinal(): float {
        return $this->calcularTotalBruto() - $this->calcularDesconto() + $this->calcularImposto();
    }

    public function exibirPedido(): string {
       
        $bruto    = number_format($this->calcularTotalBruto(), 2, ',', '.');
        $desconto = number_format($this->calcularDesconto(), 2, ',', '.');
        $imposto  = number_format($this->calcularImposto(), 2, ',', '.');
        $final    = number_format($this->calcularTotalFinal(), 2, ',', '.');

        $tipoLabel = ($this->tipoCliente == 'premium') ? '⭐ Premium' : 'Normal';

        return "
        <div class='resultado'>
            <h3> Resumo do Pedido</h3>
            <ul>
                <li>Produto: {$this->produto}</li>
                <li>Quantidade: {$this->quantidade}</li>
                <li>Preço unitário: R$ " . number_format($this->precoUnitario, 2, ',', '.') . "</li>
                <li>Tipo de cliente: {$tipoLabel}</li>
                <hr>
                <li>Total bruto: R$ {$bruto}</li>
                <li>Desconto (10% premium): - R$ {$desconto}</li>
                <li>Imposto (8%): + R$ {$imposto}</li>
                <li><strong>💰 Total final: R$ {$final}</strong></li>
            </ul>
        </div>
        ";
    }
}
?>
