<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'image',
        'link',
        'sort_order',
        'status',
    ];

    // URL ảnh (DÙNG STORAGE)
    public function getImageUrlAttribute()
    {
        return $this->image
            ? asset('storage/'.$this->image)
            : asset('images/no-image.png');
    }
}
