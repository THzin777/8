<?php


class Produto {
    private string $nome;
    private int $estoque;
    private float $valorUnitario;


    private string $ultimaMensagem = '';

    public function __construct($nome, $estoqueInicial, $valorUnitario) {
        $this->nome          = $nome;
        $this->estoque       = max(0, (int)$estoqueInicial); 
        $this->valorUnitario = (float)$valorUnitario;
    }

  
    public function entradaEstoque(int $quantidade): bool {
        if ($quantidade <= 0) {
            $this->ultimaMensagem = "❌ Quantidade de entrada precisa ser maior que zero!";
            return false;
        }
        $this->estoque += $quantidade;
        $this->ultimaMensagem = "✅ Entrada de {$quantidade} unidade(s) registrada!";
        return true;
    }


    public function saidaEstoque(int $quantidade): bool {
        if ($quantidade <= 0) {
            $this->ultimaMensagem = "❌ Quantidade de saída precisa ser maior que zero!";
            return false;
        }
        
        if ($quantidade > $this->estoque) {
            $this->ultimaMensagem = "❌ Sem estoque suficiente! Disponível: {$this->estoque} unidade(s).";
            return false;
        }
        $this->estoque -= $quantidade;
        $this->ultimaMensagem = "✅ Saída de {$quantidade} unidade(s) registrada!";
        return true;
    }

    public function getValorTotalEstoque(): float {
        return $this->estoque * $this->valorUnitario;
    }

    public function getEstoque(): int {
        return $this->estoque;
    }

    public function getMensagem(): string {
        return $this->ultimaMensagem;
    }

    public function exibirEstoque(): string {
        $totalFormatado = number_format($this->getValorTotalEstoque(), 2, ',', '.');
        $unitFormatado  = number_format($this->valorUnitario, 2, ',', '.');

      
        $avisoEstoque = '';
        if ($this->estoque <= 5 && $this->estoque > 0) {
            $avisoEstoque = "<p style='color:orange'>⚠️ Estoque baixo! Só restam {$this->estoque} unidade(s).</p>";
        } elseif ($this->estoque == 0) {
            $avisoEstoque = "<p style='color:red'>🚨 PRODUTO ESGOTADO!</p>";
        }

        return "
        <div class='resultado'>
            <h3>📦 Estoque: {$this->nome}</h3>
            {$avisoEstoque}
            <ul>
                <li>Quantidade em estoque: <strong>{$this->estoque} unidade(s)</strong></li>
                <li>Valor unitário: R$ {$unitFormatado}</li>
                <li><strong>💰 Valor total em estoque: R$ {$totalFormatado}</strong></li>
            </ul>
        </div>
        ";
    }
}
?>
