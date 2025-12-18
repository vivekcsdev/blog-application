<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function allPosts()
    {
        $blogs = Blog::orderBy('id', 'DESC')
            ->with(['user' => function ($query) {
                $query->select('id', 'name');
            }])
            ->get();

        return response()->json([
            'posts' => $blogs
        ], 200);
    }
}
