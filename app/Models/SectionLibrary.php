<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SectionLibrary extends Model
{
    protected $table = "section_libraries";
    protected $guarded = ["id"];

    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sectionType(): BelongsTo
    {
        return $this->belongsTo(SectionTypes::class, 'section_type_id');
    }
}
