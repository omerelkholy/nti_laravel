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
        $categories = Category::all();

        return view('categories.index', [
            "categories" => $categories
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate my request
        $request->validate([
            "name" => ['required', 'max:255'],
            "description" => ["nullable", 'max:300'],
        ]);
        // create my category
        Category::create([
            "name" => $request->name,
            "description" => $request->description
        ]);
        // redirect to the index page
        // return redirect('/categories');
        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        // $category = Category::findOrFail($id);
        return view('categories.show', [
            "category" => $category
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', [
            "category" => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        // find my category
        // validate my request
        $request->validate([
            "name" => ['required', 'max:255'],
            "description" => ["nullable", 'max:300'],
        ]);
        // update my category
        $category->update([
            "name" => $request->name,
            "description" => $request->description
        ]);
        // redirect to index page
        // return redirect('/categories');
        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // find my category
        // delete category
        $category->delete();
        // redirect
        // return redirect('/categories');
        return redirect()->route('categories.index');
    }
}
