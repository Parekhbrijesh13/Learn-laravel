<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Category, Product};

class ProductController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('product.create')->with('categories',$categories);

    }
    public function index1(){
        $products = Product::all();
        return view('product.index')->with('products',$products);
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'price'=>'required|numeric',
            'description' => 'required',
            'category_id' => 'required',
        ]);

        Product::create($request->all());
        return redirect()->back()->with('success','Product Created Successfully');
    }

    public function show($id){
        $product = Product::with('category')->findOrFail($id);
        dd($product->category->name);
    }
}
