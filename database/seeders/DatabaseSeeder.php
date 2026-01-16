<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VendorProfile;
use App\Models\Store;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create(['name' => 'Vendedor', 'email' => 'admin@admin.com']);

        $vendor = VendorProfile::create([
            'user_id' => $user->id,
            'shop_name' => 'Tienda Principal',
            'shop_slug' => 'tienda-principal'
        ]);

        $store = Store::create([
            'vendor_profile_id' => $vendor->id,
            'name' => 'Sucursal Central',
            'slug' => 'sucursal-central'
        ]);

        $category = Category::create(['name' => 'General', 'slug' => 'general']);

        Product::create([
            'store_id' => $store->id,
            'category_id' => $category->id,
            'name' => 'Mi Primer Producto',
            'slug' => 'p1',
            'description' => 'Descripción de prueba',
            'price' => 100,
            'stock' => 5,
            'is_featured' => true
        ]);
    }
}