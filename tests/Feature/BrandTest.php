<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_the_site_reads_as_the_brand_plus_the_default_country(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Exshad EG')
            ->assertSee('EX');
    }

    public function test_the_country_suffix_follows_the_selected_country(): void
    {
        $this->post('/country/SA');

        $this->get('/')
            ->assertOk()
            ->assertSee('Exshad SA');
    }

    public function test_arabic_keeps_the_latin_wordmark_and_translates_the_country(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->get('/')
            ->assertOk()
            ->assertSee('Exshad مصر');
    }
}
