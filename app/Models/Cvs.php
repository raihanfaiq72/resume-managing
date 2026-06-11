<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cvs extends Model
{
    protected $table = "cvs";
    protected $guarded = ["id"];

    protected function casts(): array
    {
        return [
            'template_id' => 'integer',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(CvBatches::class, 'batch_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CvTemplates::class, 'template_id');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(CvSections::class, 'cv_id');
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(RecruitmentStages::class, 'stage_id');
    }

    public function sectionLibraries()
    {
        return $this->belongsToMany(SectionLibrary::class, 'cv_section_libraries', 'cv_id', 'section_library_id');
    }
}
