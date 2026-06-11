<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CvBatches extends Model
{
    protected $table = "cv_batches";
    protected $guarded = ["id"];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cvs(): HasMany
    {
        return $this->hasMany(Cvs::class, 'batch_id');
    }

    public function stages(): HasMany
    {
        return $this->hasMany(RecruitmentStages::class, 'batch_id');
    }
}
