<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certifications extends Model
{
    protected $table = "certifications";
    protected $guarded = ["id"];

    public function users()
    {
        return $this->belongsTo(User::class, "user_id");
    }
}
