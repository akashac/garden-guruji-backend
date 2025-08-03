<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('hd4px_products')->insert([
            [
                'name' => 'Product 1',
                'slug' => 'product-1',
                'price' => 209.00,
                'stock' => 11,
                'short_description' => 'Short description of product 1',
                'description' => 'Detailed care instructions and features for product 1',
                'category_id' => 2,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 2',
                'slug' => 'product-2',
                'price' => 219.00,
                'stock' => 12,
                'short_description' => 'Short description of product 2',
                'description' => 'Detailed care instructions and features for product 2',
                'category_id' => 3,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ],
            [
                'name' => 'Product 3',
                'slug' => 'product-3',
                'price' => 229.00,
                'stock' => 13,
                'short_description' => 'Short description of product 3',
                'description' => 'Detailed care instructions and features for product 3',
                'category_id' => 4,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 4',
                'slug' => 'product-4',
                'price' => 239.00,
                'stock' => 14,
                'short_description' => 'Short description of product 4',
                'description' => 'Detailed care instructions and features for product 4',
                'category_id' => 5,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ],
            [
                'name' => 'Product 5',
                'slug' => 'product-5',
                'price' => 249.00,
                'stock' => 15,
                'short_description' => 'Short description of product 5',
                'description' => 'Detailed care instructions and features for product 5',
                'category_id' => 6,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 6',
                'slug' => 'product-6',
                'price' => 259.00,
                'stock' => 16,
                'short_description' => 'Short description of product 6',
                'description' => 'Detailed care instructions and features for product 6',
                'category_id' => 7,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ],
            [
                'name' => 'Product 7',
                'slug' => 'product-7',
                'price' => 269.00,
                'stock' => 17,
                'short_description' => 'Short description of product 7',
                'description' => 'Detailed care instructions and features for product 7',
                'category_id' => 8,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 8',
                'slug' => 'product-8',
                'price' => 279.00,
                'stock' => 18,
                'short_description' => 'Short description of product 8',
                'description' => 'Detailed care instructions and features for product 8',
                'category_id' => 1,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ],
            [
                'name' => 'Product 9',
                'slug' => 'product-9',
                'price' => 289.00,
                'stock' => 19,
                'short_description' => 'Short description of product 9',
                'description' => 'Detailed care instructions and features for product 9',
                'category_id' => 2,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 10',
                'slug' => 'product-10',
                'price' => 299.00,
                'stock' => 20,
                'short_description' => 'Short description of product 10',
                'description' => 'Detailed care instructions and features for product 10',
                'category_id' => 3,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ],
            [
                'name' => 'Product 11',
                'slug' => 'product-11',
                'price' => 309.00,
                'stock' => 21,
                'short_description' => 'Short description of product 11',
                'description' => 'Detailed care instructions and features for product 11',
                'category_id' => 4,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 12',
                'slug' => 'product-12',
                'price' => 319.00,
                'stock' => 22,
                'short_description' => 'Short description of product 12',
                'description' => 'Detailed care instructions and features for product 12',
                'category_id' => 5,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ],
            [
                'name' => 'Product 13',
                'slug' => 'product-13',
                'price' => 329.00,
                'stock' => 23,
                'short_description' => 'Short description of product 13',
                'description' => 'Detailed care instructions and features for product 13',
                'category_id' => 6,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 14',
                'slug' => 'product-14',
                'price' => 339.00,
                'stock' => 24,
                'short_description' => 'Short description of product 14',
                'description' => 'Detailed care instructions and features for product 14',
                'category_id' => 7,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ],
            [
                'name' => 'Product 15',
                'slug' => 'product-15',
                'price' => 349.00,
                'stock' => 25,
                'short_description' => 'Short description of product 15',
                'description' => 'Detailed care instructions and features for product 15',
                'category_id' => 8,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 16',
                'slug' => 'product-16',
                'price' => 359.00,
                'stock' => 26,
                'short_description' => 'Short description of product 16',
                'description' => 'Detailed care instructions and features for product 16',
                'category_id' => 1,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ],
            [
                'name' => 'Product 17',
                'slug' => 'product-17',
                'price' => 369.00,
                'stock' => 27,
                'short_description' => 'Short description of product 17',
                'description' => 'Detailed care instructions and features for product 17',
                'category_id' => 2,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 18',
                'slug' => 'product-18',
                'price' => 379.00,
                'stock' => 28,
                'short_description' => 'Short description of product 18',
                'description' => 'Detailed care instructions and features for product 18',
                'category_id' => 3,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ],
            [
                'name' => 'Product 19',
                'slug' => 'product-19',
                'price' => 389.00,
                'stock' => 29,
                'short_description' => 'Short description of product 19',
                'description' => 'Detailed care instructions and features for product 19',
                'category_id' => 4,
                'image' => '/storage/products/product.png',
                'is_featured' => false
            ],
            [
                'name' => 'Product 20',
                'slug' => 'product-20',
                'price' => 399.00,
                'stock' => 30,
                'short_description' => 'Short description of product 20',
                'description' => 'Detailed care instructions and features for product 20',
                'category_id' => 5,
                'image' => '/storage/products/product.png',
                'is_featured' => true
            ]
        ]);
    }
}
