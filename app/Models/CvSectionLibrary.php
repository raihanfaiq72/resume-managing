<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CvSectionLibrary extends Model
{
    protected $table = "cv_section_libraries";
    protected $guarded = ["id"];

    public function cv()
    {
        return $this->belongsTo(Cvs::class, "cv_id");
    }

    public function section_library_id()
    {
        return $this->belongsTo(SectionLibrary::class, "section_library_id");
    }
}
