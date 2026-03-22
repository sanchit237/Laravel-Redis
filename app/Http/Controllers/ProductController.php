<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Jobs\ProcessProduct;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $tenantId = $request->header('X-Tenant-ID', 1);

        return response()->json(
            $this->service->getProducts($tenantId)
        );
    }

    public function store(Request $request)
    {
        $tenantId = $request->header('X-Tenant-ID', 1);

        $product = $this->service->createProduct($request->all(), $tenantId);

        // async job
        ProcessProduct::dispatch($product);

        return response()->json($product);
    }
}
