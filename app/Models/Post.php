<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Nexus\CrudEngine\Contracts\Capabilities\FileUpload;
use Nexus\CrudEngine\Contracts\Capabilities\HasManyRelations;
use Nexus\CrudEngine\Contracts\Capabilities\ManyToManyRelations;
use Nexus\CrudEngine\Traits\HasFileUrlsTrait;

class Post extends Model implements FileUpload , HasManyRelations ,ManyToManyRelations
{
    use HasFileUrlsTrait;
    protected $fillable = [
        'title',
        'content',
        'image',
    ];

    public function requestKeysForFile(): array
    {
        return ['image'];
    }

    public function documentFullPathStore(): string
    {
        return 'posts';
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
    public function getHasManyRelations(): array
    {
        return [
            'comments'
        ];
    }

    public function getManyToManyRelations(): array
    {
        return [
            'tags'
        ];
    }
}
