<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends ContentModel
{
    public function lessons(): HasMany { return $this->hasMany(Lesson::class)->orderBy('sort_order'); }
    public function users(): BelongsToMany { return $this->belongsToMany(User::class); }
}
