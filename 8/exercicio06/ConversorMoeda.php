<?php


class ConversorMoeda {
    private float $valorEmReais;
    private string $moedaDestino; 
    private float $cotacao;

    public function __construct($valorEmReais, $moedaDestino, $cotacao) {
        $this->valorEmReais  = (float)$valorEmReais;
        $this->moedaDestino  = strtoupper($moedaDestino);
        $this->cotacao       = (float)$cotacao;
    }

    public function converter(): float {
   
        if ($this->cotacao <= 0) return 0;
        return $this->valorEmReais / $this->cotacao;
    }

 
    private function getSimbolo(): string {
        switch ($this->moedaDestino) {
            case 'USD': return '$';
            case 'EUR': return '€';
            default:    return $this->moedaDestino . ' ';
        }
    }

  
    private function formatarMoedaEstrangeira(float $valor): string {
        return number_format($valor, 2, '.', ',');
    }

    public function exibirConversao(): string {
        $valorConvertido = $this->converter();
        $simbolo         = $this->getSimbolo();

        $valorBR    = number_format($this->valorEmReais, 2, ',', '.');
        $cotacaoBR  = number_format($this->cotacao, 2, ',', '.');
        $convertido = $this->formatarMoedaEstrangeira($valorConvertido);

        return "
        <div class='resultado'>
            <h3>💱 Resultado da Conversão</h3>
            <ul>
                <li>Valor em Reais: R$ {$valorBR}</li>
                <li>Moeda destino: {$this->moedaDestino}</li>
                <li>Cotação usada: R$ {$cotacaoBR} por {$simbolo}1,00</li>
                <hr>
                <li><strong>💵 Valor convertido: {$simbolo} {$convertido}</strong></li>
            </ul>
        </div>
        ";
    }
}
?>
