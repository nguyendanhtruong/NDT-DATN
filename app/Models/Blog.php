<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'content',
        'image',
        'status',
        'author_id',
        'views',
    ];

    protected $appends = ['image_url'];

    // ✅ ACCESSOR ẢNH
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        return asset('images/no-image.png');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
