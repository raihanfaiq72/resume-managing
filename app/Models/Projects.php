<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
    protected $table = "projects";
    protected $guarded = ["id"];

    public function users()
    {
        return $this->belongsTo(User::class, "user_id");
    }
}
