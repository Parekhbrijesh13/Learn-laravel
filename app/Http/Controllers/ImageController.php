<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;

class ImageController extends Controller
{

    public function index(){
        $images = Image::all();
        return view('image.index', compact('images'));
    }

    public function create()
    {
        return view('image.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048'
        ], [
            'images.required' => 'Please select at least one image.',
        ]);

        $images = [];

        foreach ($request->file('images') as $image) {
            $path = $image->store('images', 'public');
            $images[] = $path; // store multiple paths
        }

        $image_nm = implode(',', $images);

        Image::create([
            'path' => $image_nm,
        ]);

        return redirect()->route('image.create')
            ->with('success', 'Images uploaded successfully.');
    }
}
