<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('category.index', compact('categories'));
        //return view('product.create')->with('categories',$categories);
    }

    public function create(){
        return view('category.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'category_code' => 'required|integer|unique:categories,category_code',
            'description' => 'nullable|string|max:200',
            'is_active' => 'nullable|boolean',
        ]);

        Category::create($request->all());
        return redirect()->route('category.index')->with('success','Category Create Successfully.');
    }
}
