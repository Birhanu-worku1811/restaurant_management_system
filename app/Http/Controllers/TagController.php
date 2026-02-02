<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tags = Tag::all();
        return view('admin.view_tags', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.add_tag');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Create a new tag
        Tag::create([
            'name' => $request->name,
        ]);

        // Redirect back to the tags index page with a success message
        return redirect()->route('tags')->with('success', 'Tag created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        return view('admin.edit_tag', compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Update the tag's name
        $tag_name = $request->name;
        Tag::where('id', $id)->update(['name' => $tag_name]);

        // Redirect back to the tags index page with a success message
        return redirect()->route('tags')->with('success', 'Tag updated successfully.');
    }

    /**
     * Show confirmation page before deleting a tag.
     */
    public function confirmDestroy($id)
    {
        $tag = Tag::findOrFail($id);
        return view('admin.confirm_delete_tag', compact('tag'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Delete the tag
        Tag::destroy($id);

        // Redirect back to the tags index page with a success message
        return redirect()->route('tags')->with('success', 'Tag deleted successfully.');
    }
}
