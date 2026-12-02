<?php


namespace App\Services;

use App\Contracts\ProductCatalog;

class InMemoryProductCatalog implements ProductCatalog
{
    private array $products = [
        [
            'id' => 1,
            'name' => 'Laptop',
            'price' => 15000,
        ],
        [
            'id' => 2,
            'name' => 'Keyboard',
            'price' => 500,
        ],
        [
            'id' => 3,
            'name' => 'Mouse',
            'price' => 250,
        ],
    ];

    public function all(): array
    {
        return $this->products;
    }

    public function find(int $id): ?array
    {
        foreach ($this->products as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }
}
