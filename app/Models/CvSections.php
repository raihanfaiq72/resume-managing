<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CvSections extends Model
{
    protected $table = "cv_sections";
    protected $guarded = ["id"];

    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Cvs::class, 'cv_id');
    }

    public function sectionType(): BelongsTo
    {
        return $this->belongsTo(SectionTypes::class, 'section_type_id');
    }
}
