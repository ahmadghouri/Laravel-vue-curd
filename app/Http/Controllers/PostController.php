<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch the latest posts from the database
        // and return them paginated, 10 posts per page.
        return Post::latest()->paginate(10);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'title' => 'required|string|max:225',
            'content' => 'required|string',
        ]);

        // Create a new post in the database using the validated data
        $post = Post::create($validated);

        // Return the created post as a JSON response with HTTP status 201 (Created)
        return response()->json($post, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
        return $post;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // Validate the incoming request data
          $validated = $request->validate([
            'title' => 'required|string|max:225',
            'content' => 'required|string',
        ]);

        // Update the specified post in the database with validated data
        $post->update($validated);

        // Return the updated post as a JSON response
        return response()->json($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Delete the specified post from the database
        $post->delete();

        // Return a JSON response with HTTP status 204 (No Content)
        return response()->noContent();
    }
}
