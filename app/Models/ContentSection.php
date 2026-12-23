<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentSection extends Model
{
    protected $fillable = ['section', 'title', 'description', 'image', 'cta_label', 'updated_by'];

    public function imageFile(): ?string
    {
        return match ($this->image) {
            'kemasan-skincare.webp' => 'kemasan-skincare.jpg',
            'pengumpulan.webp' => 'pengumpulan.jpg',
            default => $this->image,
        };
    }
}
