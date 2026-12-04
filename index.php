<?php

require_once __DIR__ . '/src/Services/PedidoService.php';
require_once __DIR__ . '/src/View/ViewInterface.php';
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

/**
 * Lê uma entrada do terminal e garante que ela é um número inteiro.
 *
 * @throws InvalidArgumentException se a entrada tiver qualquer caractere que não seja dígito
 */
function lerInteiro(ViewInterface $view, string $pergunta): int
{
    $entrada = $view->lerOpcao($pergunta);
    if (!ctype_digit($entrada)) {
        throw new InvalidArgumentException("Digite apenas números inteiros.");
    }
    return (int) $entrada;
}

function escolherPedido(ViewInterface $view, array $pedidos): Pedido
{
    $id = lerInteiro($view, "Número do pedido: ");
    return $pedidos[$id] ?? throw new DomainException("Pedido não encontrado.");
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
                $view->exibirCardapio($cardapio);
                $idProduto = lerInteiro($view, "Número do produto: ");
                if (!isset($cardapio[$idProduto])) {
                    $view->exibirMensagem("Produto não encontrado.");
                    break;
                }
                $qtd = lerInteiro($view, "Quantidade: ");
                $service->adicionarItem($pedido, $cardapio[$idProduto], $qtd);
                $view->exibirMensagem("Item adicionado.");
                break;

            case '4':
                $pedido = escolherPedido($view, $pedidos);
                $service->avancarPedido($pedido);
                $view->exibirMensagem("Pedido #{$pedido->getId()} agora está: {$pedido->getEstado()}");
                break;

            case '5':
                $pedido = escolherPedido($view, $pedidos);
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