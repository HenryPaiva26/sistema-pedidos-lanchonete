<?php

require_once __DIR__ . '/ItemPedido.php';

class Pedido
{
    public const RECEBIDO   = 'RECEBIDO';
    public const EM_PREPARO = 'EM_PREPARO';
    public const PRONTO     = 'PRONTO';
    public const ENTREGUE   = 'ENTREGUE';
    public const CANCELADO  = 'CANCELADO';

    /** @var ItemPedido[] */
    private array $itens = [];
    private string $estado = self::RECEBIDO;

    public function __construct(private int $id) {}

    public function adicionarItem(ItemPedido $item): void
    {
        if ($this->estado !== self::RECEBIDO) {
            throw new DomainException("Pedido não aceita novos itens no estado {$this->estado}.");
        }
        $this->itens[] = $item;
    }

    public function calcularTotal(): float
    {
        $total = 0.0;
        foreach ($this->itens as $item) {
            $total += $item->calcularSubtotal();
        }
        return $total;
    }

    public function avancar(): void
    {
        $this->estado = match ($this->estado) {
            self::RECEBIDO   => self::EM_PREPARO,
            self::EM_PREPARO => self::PRONTO,
            self::PRONTO     => self::ENTREGUE,
            default => throw new DomainException("Não é possível avançar um pedido no estado {$this->estado}."),
        };
    }

    public function cancelar(): void
    {
        if ($this->estado !== self::RECEBIDO && $this->estado !== self::EM_PREPARO) {
            throw new DomainException("Não é possível cancelar um pedido no estado {$this->estado}.");
        }
        $this->estado = self::CANCELADO;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function getId(): int
    {
        return $this->id;
    }

    /** @return ItemPedido[] */
    public function getItens(): array
    {
        return $this->itens;
    }
}