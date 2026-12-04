<?php

require_once __DIR__ . '/src/Services/PedidoService.php';
require_once __DIR__ . '/src/View/TerminalView.php';

$view    = new TerminalView();
$service = new PedidoService();

$cardapio = [
    1 => new Produto(1, 'X-Burguer', 18.50),
    2 => new Produto(2, 'X-Salada', 20.00),
    3 => new Produto(3, 'Batata Frita', 12.00),
    4 => new Produto(4, 'Refrigerante', 6.00),
];

/** @var Pedido[] $pedidos */
$pedidos = [];

function escolherPedido(TerminalView $view, array $pedidos): ?Pedido
{
    $id = (int) $view->lerOpcao("Número do pedido: ");
    return $pedidos[$id] ?? null;
}

do {
    $view->exibirMenu();
    $opcao = $view->lerOpcao();

    try {
        switch ($opcao) {
            case '1':
                $view->exibirCardapio($cardapio);
                break;

            case '2':
                $pedido = $service->criarPedido();
                $pedidos[$pedido->getId()] = $pedido;
                $view->exibirMensagem("Pedido #{$pedido->getId()} criado.");
                break;

            case '3':
                $pedido = escolherPedido($view, $pedidos);
                if ($pedido === null) {
                    $view->exibirMensagem("Pedido não encontrado.");
                    break;
                }
                $view->exibirCardapio($cardapio);
                $idProduto = (int) $view->lerOpcao("Número do produto: ");
                if (!isset($cardapio[$idProduto])) {
                    $view->exibirMensagem("Produto não encontrado.");
                    break;
                }
                $qtd = (int) $view->lerOpcao("Quantidade: ");
                $service->adicionarItem($pedido, $cardapio[$idProduto], $qtd);
                $view->exibirMensagem("Item adicionado.");
                break;

            case '4':
                $pedido = escolherPedido($view, $pedidos);
                if ($pedido === null) {
                    $view->exibirMensagem("Pedido não encontrado.");
                    break;
                }
                $service->avancarPedido($pedido);
                $view->exibirMensagem("Pedido #{$pedido->getId()} agora está: {$pedido->getEstado()}");
                break;

            case '5':
                $pedido = escolherPedido($view, $pedidos);
                if ($pedido === null) {
                    $view->exibirMensagem("Pedido não encontrado.");
                    break;
                }
                $service->cancelarPedido($pedido);
                $view->exibirMensagem("Pedido #{$pedido->getId()} cancelado.");
                break;

            case '6':
                $view->exibirPedidos($pedidos);
                break;

            case '0':
                $view->exibirMensagem("Até logo!");
                break;

            default:
                $view->exibirMensagem("Opção inválida.");
        }
    } catch (DomainException | InvalidArgumentException $e) {
        $view->exibirMensagem("Erro: " . $e->getMessage());
    }
} while ($opcao !== '0');