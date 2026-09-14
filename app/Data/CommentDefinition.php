<?php

namespace App\Data;

use App\Models\Comment;
use App\Models\Post;
use Nexus\BulkImports\Definitions\DataDefinition;
use Nexus\BulkImports\Fields\Field;
use Nexus\BulkImports\Fields\RelationField;

class CommentDefinition extends DataDefinition
{
    public function model(): string
    {
        return Comment::class;
    }

    public function allowsGuests(): bool
    {
        return true;
    }

    public function fields(): array
    {
        return [
            RelationField::make('post')
                ->column('post_id')
                ->excelColumn('Post')
                ->belongsTo('post', Post::class)
                ->importBy('title')
                ->storeUsing('id')
                ->exportUsing('title')
                ->templateUsing('title')
                ->dropdown()
                ->required()
                ->unique()
                ->exportable(),

            Field::make('body')
                ->column('body')
                ->excelColumn('Comment')
                ->text()
                ->required()
                ->unique()
                ->exportable(),
        ];
    }

    public function sorts(): array
    {
        return [
            'id' => 'id',
        ];
    }
}
