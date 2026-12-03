<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends ContentModel
{
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
}
