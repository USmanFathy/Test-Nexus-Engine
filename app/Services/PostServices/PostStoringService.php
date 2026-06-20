<?php

namespace App\Services\PostServices;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Nexus\CrudEngine\Services\Crud\AbstractStoreService;

class PostStoringService extends AbstractStoreService
{

    /**
     * @inheritDoc
     */
    public function model(): string
    {
        return Post::class;
    }

    /**
     * @inheritDoc
     */
    public function requestFile(): string
    {
        return PostRequest::class;
    }
    public function successMessage(): string
    {
        return 'Post created successfully';
    }
}
