<?php

namespace App\Services\PostServices;

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Nexus\CrudEngine\Services\Crud\AbstractDeleteService;

class PostDeletingService extends AbstractDeleteService
{
    public function model(): string
    {
        return Post::class;
    }

    public function resolveTargets(): Collection
    {
        return Post::query()
            ->whereKey(request()->route('post'))
            ->get();
    }

    public function successMessage(): string
    {
        return 'Post deleted successfully';
    }

    public function partialSuccessMessage(): string
    {
        return 'Some posts could not be deleted';
    }

    public function errorMessage(): string
    {
        return 'Failed to delete post';
    }
}
