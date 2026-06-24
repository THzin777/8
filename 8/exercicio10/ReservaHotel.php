<?php

class ReservaHotel {
    private string $nomeHospede;
    private int $numeroNoites;
    private string $tipoQuarto;

   
    private array $precos = [
        'simples' => 120.00,
        'luxo'    => 200.00,
        'suite'   => 350.00
    ];


    const NOITES_DESCONTO  = 5;
    const PERCENTUAL_DESCONTO = 0.10; 

    public function __construct($nomeHospede, $numeroNoites, $tipoQuarto) {
        $this->nomeHospede   = $nomeHospede;
        $this->numeroNoites  = (int)$numeroNoites;
        $this->tipoQuarto    = strtolower($tipoQuarto);
    }

    private function getPrecoDiaria(): float {
    
        return $this->precos[$this->tipoQuarto] ?? 0;
    }

    public function calcularTotalSemDesconto(): float {
        return $this->getPrecoDiaria() * $this->numeroNoites;
    }

    public function calcularDesconto(): float {
       
        if ($this->numeroNoites > self::NOITES_DESCONTO) {
            return $this->calcularTotalSemDesconto() * self::PERCENTUAL_DESCONTO;
        }
        return 0.0;
    }

    public function calcularTotalFinal(): float {
        return $this->calcularTotalSemDesconto() - $this->calcularDesconto();
    }

    public function getMensagemBoasVindas(): string {
      
        switch ($this->tipoQuarto) {
            case 'suite':
                return " Bem-vindo(a), {$this->nomeHospede}! Nossa melhor suíte está pronta para você!";
            case 'luxo':
                return " Bem-vindo(a), {$this->nomeHospede}! Esperamos que aproveite sua estadia de luxo!";
            default:
                return " Bem-vindo(a), {$this->nomeHospede}! Boa estadia!";
        }
    }

    public function exibirReserva(): string {
        $diaria   = number_format($this->getPrecoDiaria(), 2, ',', '.');
        $subtotal = number_format($this->calcularTotalSemDesconto(), 2, ',', '.');
        $desconto = number_format($this->calcularDesconto(), 2, ',', '.');
        $total    = number_format($this->calcularTotalFinal(), 2, ',', '.');

        $tipoFormatado = ucfirst($this->tipoQuarto);
        $avisoDesconto = ($this->numeroNoites > self::NOITES_DESCONTO)
            ? " Desconto de 10% aplicado (mais de 5 noites)!"
            : "ℹ Para 10% de desconto, hospede-se mais de 5 noites.";

        return "
        <div class='resultado'>
            <p><em>{$this->getMensagemBoasVindas()}</em></p>
            <h3> Resumo da Reserva</h3>
            <ul>
                <li>Hóspede: {$this->nomeHospede}</li>
                <li>Tipo de Quarto: {$tipoFormatado}</li>
                <li>Diária: R$ {$diaria}</li>
                <li>Número de Noites: {$this->numeroNoites}</li>
                <hr>
                <li>Subtotal: R$ {$subtotal}</li>
                <li>Desconto: - R$ {$desconto}</li>
                <li><small>{$avisoDesconto}</small></li>
                <li><strong>💰 Total Final: R$ {$total}</strong></li>
            </ul>
        </div>
        ";
    }
}
?>
