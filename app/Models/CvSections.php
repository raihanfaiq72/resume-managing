<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CvSections extends Model
{
    protected $table = "cv_sections";
    protected $guarded = ["id"];

    public function cv_id()
    {
        return $this->belongsTo(Cvs::class, "cv_id");
    }

    public function section_type_id()
    {
        return $this->belongsTo(SectionTypes::class, "section_type_id");
    }
}
