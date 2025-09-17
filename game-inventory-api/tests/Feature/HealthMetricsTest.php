<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HealthMetricsTest extends TestCase
{
    #[Test]
    public function health_endpoint(): void
    {
        $this->getJson(route('health'))
            ->assertOk()
            ->assertJsonStructure(['status','db','redis','timestamp']);
    }

    #[Test]
    public function metrics_endpoint_text_format(): void
    {
        $res = $this->get(route('metrics'))->assertOk();

        $ct = $res->headers->get('Content-Type');
        $this->assertNotNull($ct);

        $this->assertStringStartsWith('text/plain; version=0.0.4', $ct);
        $this->assertStringContainsStringIgnoringCase('charset=utf-8', $ct);

        $res->assertSee('# HELP', false);
        $res->assertSee('# TYPE', false);
    }
}
