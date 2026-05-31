<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cvs extends Model
{
    protected $table = "cvs";
    protected $guarded = ["id"];

    public function batch_id()
    {
        return $this->belongsTo(CvBatches::class, "batch_id");
    }

    public function template_id()
    {
        return $this->belongsTo(CvTemplates::class, "template_id");
    }
}
