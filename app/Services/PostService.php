<?php

namespace App\Services;

use App\Models\Post;
use App\Validators\PostValidator;


class PostService
{
    public function CreatePost(array $data): Post
    {
        PostValidator::ValidateCreate($data);
        return Post::create($data);
    }

    public function GetAllPosts(array $params)
    {
        $publicationsQuery = Post::select('*');
        if(isset($params['user_id'])){
            $publicationsQuery->where('user_id', $params['user_id']);
        };
        $publicationsQuery
            ->when(isset($params['startdate']), function ($query) use ($params) {
                $query->where('created_at', '>=', $params['startdate']);
            })
            ->when(isset($params['enddate']), function ($query) use ($params) {
                $query->where('created_at', '<=', $params['enddate']);
            });

        if (isset($params['sort_by']) && in_array($params['sort_by'], ['title', 'created_at'])) {
            $publicationsQuery->orderBy($params['sort_by'], $params['order'] ?? 'desc');
        }

        $publications = $publicationsQuery
            ->skip($params['offset'] ?? 0)
            ->take($params['limit'] ?? 10)
            ->get();

        return $publications;
    }
}
