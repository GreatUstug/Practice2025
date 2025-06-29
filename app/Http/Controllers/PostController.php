<?php

namespace App\Http\Controllers;

use App\Models\Post;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'text' => 'required|string'         
        ]);

        $post = Post::create($validatedData); // Корректное использование модели
        return response()->json(['message' => 'Пост успешно создан!', 'post' => $post], 201);
    }
}