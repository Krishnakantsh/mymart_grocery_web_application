<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Crypt;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {


        return view('backend/pages/products/view-all');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

        $product = null;

        if ($request->has('token')) {
            try {
                $id = Crypt::decryptString($request->token);
                $product = Product::findOrFail($id);
            } catch (\Exception $e) {
                return redirect()->route('api.product.index')->with('error', 'Invalid product token');
            }
        }

        $categories = Category::where('is_active', true)->get();

        return view('backend.pages.products.add-product', compact('categories', 'product'));
    }



    public function get(Request $request)
    {

      
        
        $products = Product::with('category')->get();

        // ✅ Har product ke image aur encrypted_id add karo
        $products->transform(function ($item) {
            $item->image = $item->image ? asset($item->image) : asset('backend/assets/myimages/no-image.png');
            $item->encrypted_id = Crypt::encryptString($item->id); // 👈 Encrypted ID add
            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }


    public function store(Request $request)
    {
        $isUpdate = $request->has('id'); // 👈 Agar id hai to update mode

        $rules = [
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'slug'           => ['required', 'string', 'max:255', 'unique:products,slug' . ($isUpdate ? ',' . $request->id : '')],
            'price'          => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock_quantity' => 'nullable|integer|min:0',
            'is_active'      => 'required|boolean',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ];

        $validated = $request->validate($rules);

        // ✅ Image upload logic
        if ($request->hasFile('image')) {
            $filename = time() . "_" . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('uploads/products'), $filename);
            $validated['image'] = 'uploads/products/' . $filename;
        }

        // ✅ Create or Update logic
        if ($isUpdate) {
            $product = Product::findOrFail($request->id);
            $product->update($validated);
            $message = 'Product updated successfully';
        } else {
            Product::create($validated);
            $message = 'Product added successfully';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }




    public function destroy(Request $request)
    {
        // Product fetch
        $product = Product::findOrFail($request->id);

        // ✅ Image delete from disk
        if ($product->image && File::exists(public_path($product->image))) {
            File::delete(public_path($product->image));
        }

        // ✅ Delete product record
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully!',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function update(Request $request, $id)
    {

        $res = Product::findOrFail($id);


        $res->is_active = !$res->is_active;

        $res->save();

        return response()->json([

            'success' => 'ok',
            'message' => 'Product Status Changed !!!',
            'data' => $res,

        ]);
    }
}
