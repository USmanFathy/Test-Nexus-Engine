<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\PostServices\PostDeletingService;
use App\Services\PostServices\PostStoringService;
use App\Services\PostServices\PostUpdateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class PostController extends Controller
{
    public function store(PostStoringService $service)
    {
        return response()->json(
            $service->store()
        );
    }
    public function index()
    {
        return Response::success(Post::with(['comments.replies','tags'])->get()->toArray());
    }
    public function update(PostUpdateService $service)
    {
        return response()->json(
            $service->update()
        );
    }

    public function destroy(PostDeletingService $service)
    {
        return response()->json(
            $service->delete()
        );
    }
}
