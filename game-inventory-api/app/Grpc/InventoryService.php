<?php

namespace App\Grpc;

use App\Models\Item;
use Spiral\RoadRunner\GRPC; // interfaces
use Spiral\RoadRunner\GRPC\ContextInterface;

// Generated stubs would normally be placed under app/Grpc/Generated via protoc.
// Here, implement service manually using RR generic handler for brevity.

class InventoryService implements GRPC\ServiceInterface
{
    public function __construct() {}

    public function getName(): string { return 'inventory.InventoryService'; }

    public function handle(ContextInterface $ctx, string $method, $req): array
    {
        if ($method === 'GetItemById') {
            $id = (int)($req['id'] ?? 0);
            $item = Item::findOrFail($id);
            return [
                'id' => $item->id,
                'name' => $item->name,
                'type' => $item->type,
                'rarity' => $item->rarity,
                'quantity' => $item->quantity,
            ];
        }
        throw new \RuntimeException('Unknown method '.$method);
    }
}
