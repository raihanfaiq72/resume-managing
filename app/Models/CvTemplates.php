<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CvTemplates extends Model
{
    protected $table = "cv_templates";
    protected $guarded = ["id"];

    public function cvs(): HasMany
    {
        return $this->hasMany(Cvs::class, 'template_id');
    }
}
