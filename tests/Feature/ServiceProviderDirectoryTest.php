<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ServiceProvider;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ServiceProviderDirectoryTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        // Ensure we have at least 3 predictable test categories without touching factory randomness.
        $cats = collect([
            Category::firstOrCreate(['name' => 'Test Category 1']),
            Category::firstOrCreate(['name' => 'Test Category 2']),
            Category::firstOrCreate(['name' => 'Test Category 3']),
        ]);

        // Seed providers under these known categories
        $cats->each(function ($cat) {
            ServiceProvider::factory()->count(10)->create([
                'category_id' => $cat->id,
            ]);
        });
    }

    public function test_index_shows_paginated_providers()
    {
        $res = $this->get(route('service-providers.index'));

        $res->assertOk()
            ->assertSee('Providers')
            ->assertSee('Category:')
            ->assertSee('</article>', false); // at least one card rendered

        // Default Laravel pagination renders Previous / Next
        $res->assertSee('Previous')
            ->assertSee('Next');
    }

    public function test_index_filters_by_category()
    {
        // We know these exist from setUp()
        $category = Category::where('name', 'Test Category 1')->firstOrFail();
        $other = Category::where('name', 'Test Category 2')->firstOrFail();

        ServiceProvider::factory()->create([
            'category_id' => $category->id,
            'name'        => 'InCat, LLC',
        ]);

        ServiceProvider::factory()->create([
            'category_id' => $other->id,
            'name'        => 'OutCat, Inc',
        ]);

        $res = $this->get(route('service-providers.index', ['category' => $category->id]));

        $res->assertOk()
            ->assertSee('InCat, LLC')
            ->assertDontSee('OutCat, Inc');
    }

    public function test_show_displays_provider_profile()
    {
        // Tie Acme explicitly to a known test category to avoid factory creating a new random Category
        $acmeCategory = Category::firstOrCreate(['name' => 'Test Category Acme']);

        $sp = ServiceProvider::factory()
            ->acme()
            ->create(['category_id' => $acmeCategory->id]);

        $res = $this->get(route('service-providers.show', $sp));

        $res->assertOk()
            ->assertSee('Acme Providers')
            ->assertSee('Category:')
            ->assertSee('logo'); // alt text contains "logo"
    }

    public function test_index_markup_hints_for_lcp_and_lazy_images()
    {
        // Ensure multiple providers on first page
        ServiceProvider::factory()->count(5)->create();

        $html = $this->get(route('service-providers.index'))->getContent();

        $this->assertStringContainsString('fetchpriority="high"', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertStringContainsString('decoding="async"', $html);
        $this->assertMatchesRegularExpression('/aspect-ratio:\s*16\/9/', $html);
    }

    public function test_index_avoids_n_plus_one_on_category()
    {
        // Warm up: ensure there are enough rows
        ServiceProvider::factory()->count(10)->create();

        $queries = 0;
        DB::enableQueryLog();
        DB::flushQueryLog();
        DB::listen(function () use (&$queries) {
            $queries++;
        });

        $this->get(route('service-providers.index'))->assertOk();

        // Expect a small, stable number of queries (e.g., providers + categories + count)
        $this->assertTrue($queries <= 5, 'Too many queries detected on index (possible N+1). Actual: ' . $queries);
    }
}
