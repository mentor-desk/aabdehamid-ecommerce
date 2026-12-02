<?php


namespace App\Http\Controllers;

use App\Contracts\ProductCatalog;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(
        private ProductCatalog $catalog
    )
    {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->catalog->all(),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $product = $this->catalog->find($id);

        if ($product === null) {
            return response()->json([
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'data' => $product,
        ]);
    }
}
