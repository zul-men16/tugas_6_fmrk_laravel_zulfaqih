<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_genres_endpoint_returns_success(): void
    {
        $response = $this->getJson('/api/genres');

        $response->assertStatus(200);
    }
}
