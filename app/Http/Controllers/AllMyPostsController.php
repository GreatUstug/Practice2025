<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class AllMyPostsController extends Controller
{
    public function showallmy(Request $request)
    {
        try {
            $user_id = Auth::id();
            $sortBy = $request->input('sort_by', 'created_at');
            $order = $request->input('order', 'desc');
            $limit = $request->input('limit', 10);
            $offset = $request->input('offset', 0);

            $publicationsQuery = Post::select('*');
            $publicationsQuery -> where('user_id', $user_id);
            $publicationsQuery -> when($sortBy && in_array($sortBy, ['title', 'created_at']), function ($query) use ($sortBy, $order) {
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
