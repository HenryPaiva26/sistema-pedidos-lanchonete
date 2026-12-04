# Sistema de Pedidos de Lanchonete

Sistema em PHP (orientado a objetos) para registrar pedidos de uma lanchonete. Desenvolvido como trabalho final da disciplina de Implementação de Software, relacionando diagramas UML com código.

## Funcionalidades

- Exibir o cardápio
- Criar pedido
- Adicionar item ao pedido
- Avançar o estado do pedido
- Cancelar pedido
- Listar pedidos

## Como executar

1. Instale o PHP 8 ou superior.
2. Clone o repositório:
   ```bash
   git clone https://github.com/HenryPaiva26/sistema-pedidos-lanchonete.git
   cd sistema-pedidos-lanchonete
   ```
3. Execute no terminal:
   ```bash
   php index.php
   ```

## Tecnologias e ferramentas

- PHP 8+
- Git e GitHub (versionamento)
- VS Code
- Visual Paradigm Online (diagramas UML)

## Estrutura do projeto


sistema-pedidos-lanchonete/
├── index.php              # ponto de entrada (CLI)
├── src/
│   ├── Models/            # Pedido, ItemPedido, Produto
│   ├── Services/          # PedidoService
│   └── View/              # TerminalView
├── docs/
│   ├── diagramas/         # diagramas UML (PNG + fonte)
│   └── documentacao.md    # requisitos e regras de negócio
└── README.md


## Diagramas UML

| Diagrama | Arquivo |
|---|---|
| Classes | `docs/diagramas/classes.png` |
| Sequência (adicionar item ao pedido) | `docs/diagramas/sequencia.png` |
| Máquina de estados (Pedido) | `docs/diagramas/estados.png` |
| Componentes | `docs/diagramas/componentes.png` |

## Estados do pedido

`Recebido → EmPreparo → Pronto → Entregue`

`Recebido` e `EmPreparo` podem ir para `Cancelado`. `Entregue` e `Cancelado` são estados finais.

## Autores

Henry Paiva e Victor Wegner
