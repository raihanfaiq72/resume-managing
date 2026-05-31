<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionLibrary extends Model
{
    protected $table = "section_libraries";
    protected $guarded = ["id"];

    public function users()
    {
        return $this->belongsTo(User::class, "user_id");
    }

    public function section_type_id()
    {
        return $this->belongsTo(SectionTypes::class, "section_type_id");
    }
}
