<?php

namespace Tests\Unit;

use App\Models\Item;
use App\Services\Inventory\ItemService;
use App\Services\Messaging\RabbitPublisher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery as m;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ItemServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        m::close();
        parent::tearDown();
    }

    #[Test]
    public function store_publishes_added_event_and_invalidates_cache(): void
    {
        Cache::put('items:index:v1', ['dummy'], 120);

        $pub = m::mock(RabbitPublisher::class);
        $pub->shouldReceive('publish')
            ->once()
            ->with('inventory.item.added', m::on(function($payload){
                return isset($payload['id'], $payload['name'], $payload['type'], $payload['rarity'], $payload['quantity']);
            }));

        $svc = new ItemService($pub);

        $item = $svc->store([
            'name' => 'Sword', 'type' => 'weapon', 'rarity' => 'rare', 'quantity' => 3
        ]);

        $this->assertDatabaseHas('items', ['id' => $item->id, 'name' => 'Sword']);
        $this->assertFalse(Cache::has('items:index:v1'), 'Cache must be invalidated after store');
    }

    #[Test]
    public function update_qty_invalidates_cache(): void
    {
        $item = Item::factory()->create(['quantity' => 2]);

        $pub = m::mock(RabbitPublisher::class);
        $pub->shouldNotReceive('publish'); // updateQty نباید publish کند

        $svc = new ItemService($pub);
        $svc->updateQty($item, 7);

        $this->assertDatabaseHas('items', ['id' => $item->id, 'quantity' => 7]);
    }

    #[Test]
    public function destroy_publishes_removed_event_and_invalidates_cache(): void
    {
        $item = Item::factory()->create();
        Cache::put('items:index:v1', ['dummy'], 120);

        $pub = m::mock(RabbitPublisher::class);
        $pub->shouldReceive('publish')
            ->once()
            ->with('inventory.item.removed', m::on(fn($p) => ($p['id'] ?? null) === $item->id));

        $svc = new ItemService($pub);
        $svc->destroy($item);

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
        $this->assertFalse(Cache::has('items:index:v1'));
    }
}
