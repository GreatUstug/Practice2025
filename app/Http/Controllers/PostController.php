<?php

namespace App\Http\Controllers;

use App\Services\PostService;
use App\Services\ParamsHandlerService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use function PHPUnit\Framework\throwException;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }
    public function Create(Request $request)
    {
        try {
            $post = $this->postService->createPost($request->all());
            return response()->json(['message' => 'Post create succesfull!', 'post' => $post], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Server Error',
                'details' => $e->getMessage(),
            ], 500);
        }
    }

    public function ShowAll(Request $request)
    {
        try {
            $params = ParamsHandlerService::handle($request);
            $publications = $this->postService->GetAllPosts($params);
            return response()->json($publications, 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Internal server error',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public function ShowAllMy(Request $request)
    {
        try {
            $params = ParamsHandlerService::Handle($request);
            $user_id = Auth::id();
            $params['user_id'] = $user_id;
            $publications = $this->postService->GetAllPosts($params);
            return response()->json($publications, 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Internal server error',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
