<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Auth;
class ProductController extends Controller
{
    //
        public function addProduct(Request $request)
    {
        $user=Auth::user();
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products,slug',
            'sku' => 'required|string|unique:products,sku',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ], [
            'name.required' => 'Product name is required',
            'slug.required' => 'Slug is required',
            'slug.unique' => 'Slug already exists',
            'sku.required' => 'SKU is required',
            'sku.unique' => 'SKU already exists',
            'price.required' => 'Price is required',
            'price.numeric' => 'Price must be a number',
            'stock.required' => 'Stock is required',
            'stock.integer' => 'Stock must be a number'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'status' => 422
            ], 422);
        }

        try {
            $product = Product::create($validator->validated());
            
            return response()->json([
                'message' => 'Product created successfully',
                'product' => $product,
                'status' => 201
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create product',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }
}