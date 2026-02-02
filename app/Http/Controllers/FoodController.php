<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use App\Models\Tag;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foods = Food::with('tags', 'category')->get();
        return view('admin.view_foods', compact('foods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all(); // Fetch all tags
        return view('admin.add_food', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'unique:foods',
        ]);

        $name = $request->name;
        $code = $request->code;
        $price = $request->price;
        $category_id = $request->category;
        $type = $request->get('type', 'normal');
        $tags = $request->tags;

        $food = Food::create([
            'name' => $name,
            'code' => $code,
            'price' => $price,
            'category_id' => $category_id,
            'type' => $type,
        ]);

        $food->tags()->sync($tags); // Attach tags to the food item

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
        $food = Food::with('tags')->find($id);
        $categories = Category::all();
        $tags = Tag::all(); // Fetch all tags
        return view('admin.edit_food', compact('food', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'unique:foods,code,' . $id,
        ]);

        $name = $request->name;
        $code = $request->code;
        $price = $request->price;
        $category_id = $request->category;
        $type = $request->get('type', 'normal');
        $tags = $request->tags;

        $food = Food::find($id);
        $food->update([
            'name' => $name,
            'code' => $code,
            'price' => $price,
            'category_id' => $category_id,
            'type' => $type,
        ]);

        $food->tags()->sync($tags);

        return redirect()->route('view-foods');
    }

    /**
     * Show confirmation page before deleting.
     */
    public function confirmDestroy($id)
    {
        $food = Food::with('category')->find($id);
        if (!$food) {
            return redirect()->route('view-foods')->with('error', 'Food not found.');
        }
        return view('admin.confirm_delete_food', ['food' => $food]);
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
