<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Exhibition extends Model
{
    protected $fillable = ['name', 'venue', 'start_date', 'end_date', 'description'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function artworks(): BelongsToMany
    {
        return $this->belongsToMany(Artwork::class);
    }
}
