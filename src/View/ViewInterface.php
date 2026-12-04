<?php
// src/View/ViewInterface.php

require_once __DIR__ . '/../Models/Produto.php';
require_once __DIR__ . '/../Models/Pedido.php';

interface ViewInterface
{
    public function exibirMenu(): void;

    /** @param Produto[] $produtos */
    public function exibirCardapio(array $produtos): void;

    /** @param Pedido[] $pedidos */
    public function exibirPedidos(array $pedidos): void;

    public function exibirMensagem(string $mensagem): void;

    public function lerOpcao(string $pergunta = "Opção: "): string;
}