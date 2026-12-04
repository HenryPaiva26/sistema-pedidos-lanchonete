<?php
// src/View/TerminalView.php

require_once __DIR__ . '/ViewInterface.php';
require_once __DIR__ . '/../Models/Produto.php';
require_once __DIR__ . '/../Models/Pedido.php';

class TerminalView implements ViewInterface
{
    public function exibirMenu(): void
    {
        echo "\n=== LANCHONETE ===\n";
        echo "1 - Exibir cardápio\n";
        echo "2 - Criar pedido\n";
        echo "3 - Adicionar item ao pedido\n";
        echo "4 - Avançar pedido\n";
        echo "5 - Cancelar pedido\n";
        echo "6 - Listar pedidos\n";
        echo "0 - Sair\n";
    }

    /** @param Produto[] $produtos */
    public function exibirCardapio(array $produtos): void
    {
        echo "\n--- Cardápio ---\n";
        foreach ($produtos as $p) {
            echo "{$p->getId()} - {$p->getNome()} (R$ " . number_format($p->getPreco(), 2, ',', '.') . ")\n";
        }
    }

    /** @param Pedido[] $pedidos */
    public function exibirPedidos(array $pedidos): void
    {
        echo "\n--- Pedidos ---\n";
        if (empty($pedidos)) {
            echo "Nenhum pedido criado.\n";
            return;
        }
        foreach ($pedidos as $p) {
            echo "Pedido #{$p->getId()} | {$p->getEstado()} | Total: R$ "
                . number_format($p->calcularTotal(), 2, ',', '.') . "\n";
            foreach ($p->getItens() as $item) {
                echo "   - {$item->getQuantidade()}x {$item->getProduto()->getNome()}\n";
            }
        }
    }

    public function exibirMensagem(string $mensagem): void
    {
        echo $mensagem . "\n";
    }

    public function lerOpcao(string $pergunta = "Opção: "): string
    {
        echo $pergunta;
        return trim(fgets(STDIN));
    }
}