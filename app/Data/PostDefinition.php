<?php

namespace App\Data;

use App\Models\Post;
use Nexus\BulkImports\Definitions\DataDefinition;
use Nexus\BulkImports\Enums\DuplicateStrategy;
use Nexus\BulkImports\Fields\Field;

class PostDefinition extends DataDefinition
{
    public function model(): string
    {
        return Post::class;
    }

    public function allowsGuests(): bool
    {
        return true;
    }

    public function duplicateStrategy(): DuplicateStrategy
    {
        return DuplicateStrategy::UPSERT;
    }

    public function fields(): array
    {
        return [
            Field::make('title')
                ->column('title')
                ->excelColumn('Post Title')
                ->aliases([
                    'Title',
                    'Post Name',
                ])
                ->required()
                ->unique()
                ->rules([
                    'string',
                    'max:255',
                ])
                ->example('My First Post')
                ->exportable(),

            Field::make('content')
                ->column('content')
                ->excelColumn('Content')
                ->required()
                ->text()
                ->example('Post content here')
                ->exportable(),
        ];
    }

    public function sorts(): array
    {
        return [
            'title' => 'title',
        ];
    }
}
