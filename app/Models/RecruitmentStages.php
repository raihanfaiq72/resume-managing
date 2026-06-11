<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecruitmentStages extends Model
{
    protected $table = 'recruitment_stages';

    protected $guarded = ['id'];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(CvBatches::class, 'batch_id');
    }

    public function cvs(): HasMany
    {
        return $this->hasMany(Cvs::class, 'stage_id');
    }
}
