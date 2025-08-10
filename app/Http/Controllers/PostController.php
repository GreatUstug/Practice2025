<?php

namespace App\Http\Controllers;

use App\Services\PostService;
use App\Http\Requests\CreatePostRequest;
use App\Http\Requests\ShowAllRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function Create(CreatePostRequest $request)
    {
        $post = $this->postService->createPost($request->validated());
        return response()->json(['message' => 'Post created successfully!', 'post' => $post], 201);
    }

    public function ShowAll(ShowAllRequest $request)
    {
        $params = $request->validated();
        $publications = $this->postService->GetAllPosts($params);
        return response()->json($publications, 200);
    }

    public function ShowAllMy(Request $request)
    {
        $params = $request->validated();
        $user_id = Auth::id();
        $params['user_id'] = $user_id;
        $publications = $this->postService->GetAllPosts($params);
        return response()->json($publications, 200);
    }
}
