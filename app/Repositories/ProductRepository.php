<?php

namespace App\Repositories;
use App\Models\Product;

class ProductRepository
{
    public function getByTenant($tenantId)
    {
        return Product::where('tenant_id', $tenantId)->get();
    }

    public function create(array $data)
    {
        return Product::create($data);
    }
}
