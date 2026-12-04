<?php

require_once __DIR__ . '/../Models/Pedido.php';

class PedidoService
{
    private int $proximoId = 1;

    public function criarPedido(): Pedido
    {
        return new Pedido($this->proximoId++);
    }

    public function adicionarItem(Pedido $pedido, Produto $produto, int $qtd): void
    {
        $item = new ItemPedido($produto, $qtd);  // mensagem 2 do diagrama
        $pedido->adicionarItem($item);           // mensagem 3 do diagrama
    }

    public function avancarPedido(Pedido $pedido): void
    {
        $pedido->avancar();
    }

    public function cancelarPedido(Pedido $pedido): void
    {
        $pedido->cancelar();
    }
}