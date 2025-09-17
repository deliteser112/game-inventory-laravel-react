<?php

namespace App\Services\Inventory;

use App\Models\Item;
use App\Services\Messaging\RabbitPublisher;
use Illuminate\Support\Facades\Cache;

class ItemService
{
    private const INDEX_CACHE_KEY = 'items:index:v1';

    public function __construct(private RabbitPublisher $publisher) {}

    public static function make(): self
    {
        return new self(RabbitPublisher::make());
    }

    public function index(): array
    {
        return Cache::remember(self::INDEX_CACHE_KEY, 120, fn() => Item::query()->orderBy('id','desc')->get()->toArray());
    }

    public function store(array $data): Item
    {
        $item = Item::create($data);
        Cache::forget(self::INDEX_CACHE_KEY);
        $this->publisher->publish('inventory.item.added', ['id'=>$item->id] + $item->only(['name','type','rarity','quantity']));
        return $item;
    }

    public function updateQty(Item $item, int $qty): Item
    {
        $item->update(['quantity'=>$qty]);
        Cache::forget(self::INDEX_CACHE_KEY);
        return $item;
    }

    public function destroy(Item $item): void
    {
        $payload = ['id'=>$item->id,'name'=>$item->name];
        $item->delete();
        Cache::forget(self::INDEX_CACHE_KEY);
        $this->publisher->publish('inventory.item.removed', $payload);
    }
}
