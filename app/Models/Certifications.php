<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certifications extends Model
{
    protected $table = "certifications";
    protected $guarded = ["id"];

    protected function casts(): array
    {
        return [
            'issuer_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
