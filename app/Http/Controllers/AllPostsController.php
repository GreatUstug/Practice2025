<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class AllPostsController extends Controller
{
    public function showall(Request $request)
    {
        try {
            $sortBy = $request->input('sort_by', 'created_at');
            $order = $request->input('order', 'desc');
            $limit = $request->input('limit', 10);
            $offset = $request->input('offset', 0);

            $publicationsQuery = Post::select('*')
                ->when($sortBy && in_array($sortBy, ['title', 'created_at']), function ($query) use ($sortBy, $order) {
                    $query->orderBy($sortBy, $order);
                });

            $publications = $publicationsQuery->skip($offset)->take($limit)->get();

            return response()->json($publications, 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Internal server error',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
