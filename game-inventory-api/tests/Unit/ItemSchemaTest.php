<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ItemSchemaTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function items_table_has_expected_columns()
    {
        $this->assertTrue(
            Schema::hasColumns('items', [
                'id',
                'name',
                'type',
                'rarity',
                'quantity',
                'created_at',
                'updated_at',
            ]),
            'The "items" table is missing one or more expected columns.'
        );
    }
}
