<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Nexus\CrudEngine\Contracts\Capabilities\HasManyRelations;

class Comment extends Model implements HasManyRelations
{
    protected $fillable=['post_id','body'];
    public function replies()
    {
        return $this->hasMany(Reply::class,'comment_id','id');
    }
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
    public function getHasManyRelations(): array
    {
        return [
            'replies'
        ];
    }
}
