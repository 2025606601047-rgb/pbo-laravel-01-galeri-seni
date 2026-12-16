<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artist extends Model
{
    protected $fillable = ['name', 'nationality', 'birth_year', 'bio'];

    public function artworks(): HasMany
    {
        return $this->hasMany(Artwork::class);
    }
}
