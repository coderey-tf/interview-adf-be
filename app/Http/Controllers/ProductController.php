<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = $request->string('q');
        $products = Product::query()
            ->when($q, fn($qb) => $qb->where('sku', 'like', "%{$q}%")
                ->orWhere('name', 'like', "%{$q}%"))
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json($products->items());
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['stock'] = $data['stock'] ?? 0;

        $product = Product::create($data);
        return response()->json($product, 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product);
    }

    public function update(StoreProductRequest $request, Product $product): JsonResponse
    {
        // Untuk update, unique sku harus mengabaikan id sekarang:
        $validated = $request->validated();
        if ($validated['sku'] !== $product->sku) {
            $request->validate(['sku' => 'unique:products,sku']);
        }
        $product->update($validated);
        return response()->json($product);
    }

    public function destroy(Product $product): \Illuminate\Http\Response
    {
        $product->delete();
        return response()->noContent();
    }
}
