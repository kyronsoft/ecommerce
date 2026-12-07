<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_can_run_twice_without_duplicating_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, Store::query()->count());
        $this->assertSame(6, Category::query()->count());
        $this->assertSame(8, Product::query()->count());
        $this->assertSame(1, Order::query()->count());

        foreach (Category::query()->pluck('image') as $image) {
            $this->assertFileExists(public_path($image));
        }
    }
}
