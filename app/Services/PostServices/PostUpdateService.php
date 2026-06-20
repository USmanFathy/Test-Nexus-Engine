<?php

namespace App\Services\PostServices;

use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Nexus\CrudEngine\Services\Crud\AbstractUpdateService;

class PostUpdateService extends AbstractUpdateService
{
    public function model(): string
    {
        return Post::class;
    }

    public function requestFile(): string
    {
        return UpdatePostRequest::class;
    }

    public function resolveModel(): Model
    {
        return Post::query()->findOrFail(
            request()->route('post')
        );
    }

    public function successMessage(): string
    {
        return 'Post updated successfully';
    }

    protected function beforePersist(array $data, Model $model): array
    {
        return $data;
    }
}
