<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentSection extends Model
{
    protected $fillable = ['section', 'title', 'description', 'image', 'cta_label', 'updated_by'];
}
