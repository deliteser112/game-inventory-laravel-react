<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Services\Messaging\RabbitPublisher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery as m;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ItemApiTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        m::close();
        parent::tearDown();
    }

    #[Test]
    public function index_initially_empty(): void
    {
        $this->getJson(route('items.index'))
            ->assertOk()
            ->assertExactJson([]);
    }

    #[Test]
    public function store_update_delete_flow(): void
    {
        // Mock publisher in container
        $pub = m::mock(RabbitPublisher::class);
        $pub->shouldReceive('publish')
            ->once()
            ->with('inventory.item.added', m::type('array'));
        $pub->shouldReceive('publish')
            ->once()
            ->with('inventory.item.removed', m::type('array'));

        $this->app->instance(RabbitPublisher::class, $pub);

        // CREATE
        $res = $this->postJson(route('items.store'), [
            'name' => 'Shield', 'type' => 'armor', 'rarity' => 'common', 'quantity' => 1
        ])->assertCreated()->json();
        $id = $res['id'];

        // UPDATE qty
        $this->patchJson(route('items.updateQuantity', ['item' => $id]), ['quantity' => 7])
            ->assertOk()
            ->assertJsonPath('quantity', 7);

        // DELETE
        $this->deleteJson(route('items.destroy', ['item' => $id]))
            ->assertNoContent();
    }

    #[Test]
    public function test_validation_errors_on_store(): void
    {
        $this->postJson(route('items.store'), [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name','type','rarity','quantity']);
    }
}
