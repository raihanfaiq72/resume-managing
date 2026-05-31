<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CvSectionLibrary extends Model
{
    protected $table = "cv_section_libraries";
    protected $guarded = ["id"];

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Cvs::class, 'cv_id');
    }

    public function sectionLibrary(): BelongsTo
    {
        return $this->belongsTo(SectionLibrary::class, 'section_library_id');
    }
}
