<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievements extends Model
{
    protected $table = "achievements";
    protected $guarded = ["id"];

    public function users()
    {
        return $this->belongsTo(User::class, "user_id");
    }
}
