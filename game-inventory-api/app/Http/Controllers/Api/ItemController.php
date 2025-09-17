<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemStoreRequest;
use App\Http\Requests\ItemUpdateQuantityRequest;
use App\Models\Item;
use App\Services\Inventory\ItemService;
use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *   path="/api/v1/items",
 *   summary="List items",
 *   @OA\Response(response=200, description="OK")
 * )
 * @OA\Post(
 *   path="/api/v1/items",
 *   summary="Create item",
 *   @OA\RequestBody(
 *     required=true,
 *     @OA\JsonContent(
 *       required={"name","type","rarity","quantity"},
 *       @OA\Property(property="name", type="string"),
 *       @OA\Property(property="type", type="string"),
 *       @OA\Property(property="rarity", type="string"),
 *       @OA\Property(property="quantity", type="integer", minimum=0)
 *     )
 *   ),
 *   @OA\Response(response=201, description="Created")
 * )
 */
class ItemController extends Controller
{
    public function __construct(private ItemService $itemService)
    {
    }

    public function index()
    {
        return response()->json($this->itemService->index());
    }

    public function store(ItemStoreRequest $req)
    {
        return response()->json($this->itemService->store($req->validated()), 201);
    }

    public function updateQuantity(Item $item, ItemUpdateQuantityRequest $req)
    {
        return response()->json($this->itemService->updateQty($item, (int)$req->validated()['quantity']));
    }

    public function destroy(Item $item)
    {
        $this->itemService->destroy($item); return response()->noContent();
    }
}
