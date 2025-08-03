<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            'category' => 'All',
            'slug'     => 'all',
            'products' => Product::where('is_featured', true)   // ← filter
                ->get(),
        ]);
    }


    public function getBestSellingProducts()
    {
        return response()->json([
            'products' => Product::where('is_best_seller', true)   // ← filter
            ->get(),
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:hd4px_products,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'nullable|string',
            'category_id' => 'required|exists:hd4px_categories,id',
        ]);

        return Product::create($validated);
    }

    public function show($id)
    {
        return Product::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->only(['name', 'slug', 'description', 'price', 'image', 'category_id']));
        return $product;
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->noContent();
    }

    public function showBySlug(string $slug)
    {

        $product = Product::with([
            'faqs:id,product_id,question,answer',
            'reviews.user:id,name',
            'additionalInformation:id,product_id,where_to_use,application_frequency,dosage,instructions',
        ])->where('slug', $slug)->firstOrFail();


        // build base payload
        $payload = [
            'id'               => $product->id,
            'slug'             => $product->slug,
            'name'             => $product->name,
            'price'            => (float) $product->price,
            'shortDescription' => $product->short_description,
            'description'      => $product->description,
            'image'            => $product->image_url,
            'rating'           => round($product->reviews->avg('rating') ?? 0, 1),
            'reviewsCount'     => $product->reviews->count(),

            'faqs' => $product->faqs->map(fn ($f) => [
                'question' => $f->question,
                'answer'   => $f->answer,
            ])->values(),

            'reviews' => $product->reviews->take(10)->map(fn ($r) => [
                'name'    => $r->user->name ?? 'Anonymous',
                'rating'  => (int) $r->rating,
                'message' => $r->comment,
            ])->values(),
        ];

        //Only attach additionalInformation when category_id == 5
        if ($product->category_id == 5 && $product->additionalInformation) {
            $ai = $product->additionalInformation;
            $payload['additionalInformation'] = [
                'whereToUse'           => $ai->where_to_use,
                'applicationFrequency' => $ai->application_frequency,
                'dosage'               => $ai->dosage,
                'instructions'         => $ai->instructions,
            ];
        } else {
            $payload['additionalInformation'] = null; // or omit this key entirely
        }

        return response()->json($payload);

    }

    public function getByCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->first();

        if (! $category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        // only featured products of this category
        $products = $category->products()
            ->where('is_featured', true)     // ← new clause
            ->with('category')
            ->get();

        return response()->json([
            'category' => $category->name,
            'slug'     => $category->slug,
            'products' => $products,
        ]);
    }
}
