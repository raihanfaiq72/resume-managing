<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function cvBatches(): HasMany
    {
        return $this->hasMany(CvBatches::class);
    }

    public function sectionLibraries(): HasMany
    {
        return $this->hasMany(SectionLibrary::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Projects::class);
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(Certifications::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievements::class);
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skills::class);
    }
}
