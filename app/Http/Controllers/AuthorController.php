<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // GET /api/authors
    public function index()
    {
        $authors = Author::all();
        return response()->json($authors);
    }

    // GET /api/authors/{id}
    public function show($id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json(['message' => 'Author not found'], 404);
        }

        return response()->json($author);
    }

    // POST /api/authors (admin only)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $author = Author::create($validated);

        return response()->json([
            'message' => 'Author created successfully',
            'data' => $author
        ], 201);
    }

    // PUT /api/authors/{id} (admin only)
    public function update(Request $request, $id)
    {
        $author = Author::find($id);
        if (!$author) {
            return response()->json(['message' => 'Author not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $author->update($validated);

        return response()->json([
            'message' => 'Author updated successfully',
            'data' => $author
        ]);
    }

    // DELETE /api/authors/{id} (admin only)
    public function destroy($id)
    {
        try {
            $author = Author::find($id);

            if (!$author) {
                return response()->json(['message' => 'Author not found'], 404);
            }

            $author->delete();

            return response()->json(['message' => 'Author deleted successfully']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete author',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
