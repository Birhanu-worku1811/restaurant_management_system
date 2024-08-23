<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foods = Food::all();
        return view('admin.view_foods', compact('foods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.add_food', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code'=>'unique:foods',
        ]);
        $name = $request->name;
        $code = $request->code;
        $price = $request->price;
        $category_id = $request->category;
        $tags = $request->tags;

        Food::create([
            'name' => $name,
            'code' => $code,
            'price' => $price,
            'category_id' => $category_id,
            'tags'=> $tags,
        ]);
        return redirect()->route('view-foods');
    }

    /**
     * Display the specified resource.
     */
    public function show(Food $food)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $food = Food::find($id);
        return view('admin.edit_food', compact('food'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $name = $request->name;
        $code = $request->code;
        $price = $request->price;
        $category_id = $request->category;
        $tags = $request->tags;

        $data = [
            'name' => $name,
            'code' => $code,
            'price' => $price,
            'category_id' => $category_id,
            'tags' => $tags,
        ];

        Food::where('id', $id)->update($data);
        return redirect()->route('view-foods');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Food::where('id', $id)->delete();
        return redirect()->route('view-foods');
    }
}
