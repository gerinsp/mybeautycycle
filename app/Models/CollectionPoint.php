<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CollectionPoint extends Model
{
    protected $fillable = ['name', 'address', 'city', 'hours', 'notes', 'visible', 'updated_by'];

    public function packagingTypes(): BelongsToMany
    {
        return $this->belongsToMany(PackagingType::class);
    }
}
