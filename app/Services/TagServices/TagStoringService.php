<?php

namespace App\Services\TagServices;

use App\Http\Requests\TagRequest;
use App\Models\Tag;
use Nexus\CrudEngine\Services\Crud\AbstractStoreService;

class TagStoringService extends AbstractStoreService
{

    /**
     * @inheritDoc
     */
    public function model(): string
    {
        return Tag::class;
    }

    /**
     * @inheritDoc
     */
    public function requestFile(): string
    {
        return TagRequest::class;
    }
}
