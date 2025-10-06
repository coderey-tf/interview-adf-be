<?php

namespace App\Http\Controllers;

use App\Http\Requests\MoveStockRequest;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class StockController extends Controller
{
    public function __construct(private StockService $service) {}

    public function inbound(MoveStockRequest $request): JsonResponse
    {
        $p = $this->service->inbound(
            (int) $request->input('product_id'),
            (int) $request->input('qty')
        );

        return response()->json([
            'message' => 'Inbound berhasil',
            'product' => $p,
        ]);
    }

    public function outbound(MoveStockRequest $request): JsonResponse
    {
        try {
            $p = $this->service->outbound(
                (int) $request->input('product_id'),
                (int) $request->input('qty')
            );
            return response()->json([
                'message' => 'Outbound berhasil',
                'product' => $p,
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
