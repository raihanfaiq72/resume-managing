<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SectionTypes extends Model
{
    protected $table = "section_types";
    protected $guarded = ["id"];

    public function cvSections(): HasMany
    {
        return $this->hasMany(CvSections::class, 'section_type_id');
    }

    public function sectionLibraries(): HasMany
    {
        return $this->hasMany(SectionLibrary::class, 'section_type_id');
    }
}
