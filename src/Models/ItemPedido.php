<?php

require_once __DIR__ . '/Produto.php';

class ItemPedido
{
    public function __construct(
        private Produto $produto,
        private int $quantidade
    ) {
        if ($quantidade <= 0) {
            throw new InvalidArgumentException("A quantidade deve ser maior que zero.");
        }
    }

    public function calcularSubtotal(): float
    {
        return $this->produto->getPreco() * $this->quantidade;
    }

    public function getQuantidade(): int
    {
        return $this->quantidade;
    }

    public function getProduto(): Produto
    {
        return $this->produto;
    }
}