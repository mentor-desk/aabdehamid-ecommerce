<?php

namespace App\Contracts;

interface ProductCatalog
{
    public function all(): array;

    public function find(int $id): ?array;
}
