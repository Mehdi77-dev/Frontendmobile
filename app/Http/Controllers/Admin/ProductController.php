<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductMedia;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'size' => 'required|string',
            'price_per_day' => 'required|numeric',
            'availability' => 'boolean',
        ]);

        $product = Product::create($validated);

        return $product;
    }

    public function update(Request $request, Product $product)
    {
         $validated = $request->validate([
            'name' => 'sometimes|string',
            'description' => 'sometimes|string',
            'category_id' => 'sometimes|exists:categories,id',
            'size' => 'sometimes|string',
            'price_per_day' => 'sometimes|numeric',
            'availability' => 'boolean',
        ]);

        $product->update($validated);

        return $product;
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Product deleted']);
    }

    public function addMedia(Request $request, Product $product)
    {
        $request->validate([
            'media' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,mov,avi|max:20480', // 20MB max
            'media_type' => 'required|in:image,video',
        ]);

        $path = $request->file('media')->store('product_media', 'public');
        $url = Storage::url($path);

        $media = $product->media()->create([
            'media_url' => $url,
            'media_type' => $request->media_type,
        ]);

        return $media;
    }

    public function removeMedia(ProductMedia $media)
    {
        // Ideally remove file from storage too, but straightforward for API now
        // $path = str_replace('/storage/', '', $media->media_url);
        // Storage::disk('public')->delete($path);

        $media->delete();

        return response()->json(['message' => 'Media deleted']);
    }
}
