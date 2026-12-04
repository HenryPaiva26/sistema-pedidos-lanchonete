<?php

require_once __DIR__ . '/src/Models/Pedido.php';

$x = new Produto(1, 'X-Burguer', 18.50);
$pedido = new Pedido(1);
$pedido->adicionarItem(new ItemPedido($x, 2));

echo "Total: R$ " . number_format($pedido->calcularTotal(), 2, ',', '.') . "\n";
echo "Estado: " . $pedido->getEstado() . "\n";

$pedido->avancar();
echo "Estado: " . $pedido->getEstado() . "\n";