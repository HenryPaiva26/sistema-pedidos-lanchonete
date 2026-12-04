<?php

require_once __DIR__ . '/src/Services/PedidoService.php';

$service = new PedidoService();

$xBurguer = new Produto(1, 'X-Burguer', 18.50);
$refri    = new Produto(2, 'Refrigerante', 6.00);

$pedido = $service->criarPedido();
$service->adicionarItem($pedido, $xBurguer, 2);
$service->adicionarItem($pedido, $refri, 1);

echo "Pedido #{$pedido->getId()} - Total: R$ " . number_format($pedido->calcularTotal(), 2, ',', '.') . "\n";
echo "Estado: {$pedido->getEstado()}\n";

$service->avancarPedido($pedido);
echo "Estado: {$pedido->getEstado()}\n";

try {
    $service->adicionarItem($pedido, $refri, 1);
} catch (DomainException $e) {
    echo "Erro esperado: {$e->getMessage()}\n";
}