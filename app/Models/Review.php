<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'product_id',
        'user_id',
        'rating',
        'comment',
        'images',
        'status',
        'approved_at',
    ];

    protected $casts = [
        'images'      => 'array',
        'rating'      => 'integer',
        'status'      => 'integer',
        'approved_at' => 'datetime',
    ];

    /* =======================
     |  RELATIONSHIPS
     ======================= */

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* =======================
     |  SCOPES
     ======================= */

    // Đánh giá đã duyệt
    public function scopeApproved($query)
    {
        return $query->where('status', 1);
    }

    // Đánh giá chờ duyệt
    public function scopePending($query)
    {
        return $query->where('status', 0);
    }

    /* =======================
     |  ACCESSORS
     ======================= */

    /**
     * Trạng thái dạng text
     */
    public function getStatusTextAttribute()
    {
        return $this->status == 1 ? 'Đã duyệt' : 'Chờ duyệt';
    }

    /**
     * Hiển thị sao ★ ☆
     */
    public function getStarsAttribute()
    {
        return str_repeat('★', $this->rating)
             . str_repeat('☆', 5 - $this->rating);
    }

    /**
     * Ngày hiển thị đẹp
     */
    public function getApprovedDateAttribute()
    {
        return $this->approved_at
            ? Carbon::parse($this->approved_at)->format('d/m/Y')
            : null;
    }

    /**
     * Kiểm tra có ảnh đánh giá không
     */
    public function getHasImagesAttribute()
    {
        return !empty($this->images) && count($this->images) > 0;
    }
}
