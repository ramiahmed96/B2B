<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Smoke test: the public marketplace home page renders for a visitor.
     */
    public function test_the_marketplace_home_page_loads(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('Categories');
    }
}
