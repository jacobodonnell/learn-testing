<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use function Pest\Laravel\actingAs;

test('homepage contains empty table', function () {
    $user = User::factory()->create();

    actingAs($user)->get('/products')
                   ->assertStatus(200)
                   ->assertSee(__('No products found'));
});

test('homepage contains non empty table', function () {
    $user = User::factory()->create();

    $product = Product::create([
        'name'  => 'Product 1',
        'price' => 123
    ]);

    actingAs($user)->get('/products')
                   ->assertStatus(200)
                   ->assertDontSee(__('No products found'))
                   ->assertSee('Product 1')
                   ->assertViewHas('products', function (Collection $collection) use ($product) {
                       return $collection->contains($product);
                   });
});
