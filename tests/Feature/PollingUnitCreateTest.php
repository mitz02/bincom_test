<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PollingUnitCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_loads_and_unknown_route_returns_404(): void
    {
        $this->get('/polling-units/create')->assertStatus(200);

        $this->get('/nope')->assertStatus(404);
    }
}
