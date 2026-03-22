<?php

namespace App\Services;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class ProductService
{
    protected $repo;

    public function __construct(ProductRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getProducts($tenantId)
    {
        $versionKey = "tenant:{$tenantId}:products_version";
        $version = Cache::get($versionKey, 1);

        $cacheKey = "tenant:{$tenantId}:products:v{$version}";

        return Cache::remember($cacheKey, 60, function () use ($tenantId) {

            // Prevent cache stampede using lock
            return Cache::lock("lock:tenant:{$tenantId}:products", 10)
                ->block(5, function () use ($tenantId) {
                    return $this->repo->getByTenant($tenantId);
                });

        });
    }

    public function createProduct(array $data, $tenantId)
    {
        $data['tenant_id'] = $tenantId;

        $product = $this->repo->create($data);

        // Cache version increment instead of delete
        Cache::increment("tenant:{$tenantId}:products_version");

        return $product;
    }
}
