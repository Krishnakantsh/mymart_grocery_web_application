<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return view('backend/pages/category/view-all');
    }


    public function get(){

         $categories = Category::all();

         return response()->json([
            'success' => 'ok',
            'message'  => 'Category fetched',
            'data' => $categories,
         ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $categories = Category::where('is_active', true)->get();

        return view('backend.pages.category.add-new', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate all data coming from form data

        $validated = $request->validate([

            'parent_id' => 'nullable',
            'name'  => 'required|string|max:255',
            'slug'  => 'required|max:255|unique:categories,slug',
        ]);


        Category::create($validated);

        return response()->json([
            'success' => 'ok',
            'message' => 'Category created successfully !!!'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function destroy(Request $request, $id)
    {

        //  fetch details  by id 

        $res = Category::findOrFail($id);

        $res->delete();

        return response()->json([

            'success' => 'ok',
            'message' => 'Category deleted successfully !!! ',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function update(Request $request, $id)
    {

        $res = Category::findOrFail($id);


        $res->is_active = !$res->is_active;

        $res->save();

        return response()->json([

            'success' => 'ok',
            'message' => 'Category Status Changed !!!',
            'data' => $res,

        ]);
    }
}
