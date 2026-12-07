<?php

declare(strict_types=1);

namespace App\Domain\Order\DTO;

final readonly class CartItemDTO
{
    public function __construct(
        public int $productId,
        public int $unitId,
        public int $quantity,
    ) {}

    /**
     * @param array<int, array{
     *     product_id: int,
     *     unit_id: int,
     *     quantity: int
     * }> $items
     *
     * @return self[]
     */
    public static function collection(array $items): array
    {
        return array_map(
            static fn (array $item): self => new self(
                productId: (int) $item['product_id'],
                unitId: (int) $item['unit_id'],
                quantity: (int) $item['quantity'],
            ),
            $items
        );
    }
}
