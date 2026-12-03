<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Post extends ContentModel
{
    public function scopeVisible(Builder $query): Builder
    {
        return $query->published()->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
