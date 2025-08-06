<?php

namespace App\Http\Controllers;

use App\Services\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }
    public function Store(Request $request)
    {
        try {
            $post = $this->postService->createPost($request->all());
            return response()->json(['message' => 'Post create succesfullн!', 'post' => $post], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Server Error',
                'details' => $e->getMessage(),
            ], 500);
        }
    }
}
