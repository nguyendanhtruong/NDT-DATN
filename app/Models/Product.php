<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use App\Models\{
    ProductImage,
    Category,
    Brand,
    Review,
    StockHistory
};

class Product extends Model
{
    protected $table = 'products';

    /* =======================
     |  FILLABLE
     ======================= */
    protected $fillable = [
        'name',
        'slug',
        'price',
        'sale_price',
        'category_id',
        'brand_id',
        'image',
        'stock',
        'status',
        'short_description',
        'description',
        'is_featured',
        'is_new'
    ];

    /* =======================
     |  CASTS
     ======================= */
    protected $casts = [
        'price'       => 'float',
        'sale_price'  => 'float',
        'stock'       => 'integer',
        'status'      => 'integer',
        'is_featured' => 'boolean',
        'is_new'      => 'boolean',
    ];

    /* =======================
     |  RELATIONSHIPS
     ======================= */

    // Ảnh phụ
    public function images()
    {
        return $this->hasMany(ProductImage::class)
                    ->orderBy('sort_order');
    }

    // Danh mục
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Thương hiệu
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    // Đánh giá
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ⭐ Đánh giá đã duyệt
    public function approvedReviews()
    {
        return $this->hasMany(Review::class)
                    ->where('status', 1);
    }

    // 📦 Lịch sử kho (có hạn sử dụng)
    public function stockHistories()
    {
        return $this->hasMany(StockHistory::class);
    }

    /* =======================
     |  SCOPES
     ======================= */

    // Sản phẩm đang bán
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    // Sản phẩm nổi bật
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', 1);
    }

    // Sản phẩm mới
    public function scopeNew($query)
    {
        return $query->where('is_new', 1);
    }

    /* =======================
     |  ACCESSORS
     ======================= */

    /**
     * 🖼 URL ảnh chính
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('images/no-image.png');
        }

        $path = public_path('uploads/products/main/' . $this->image);

        return File::exists($path)
            ? asset('uploads/products/main/' . $this->image)
            : asset('images/no-image.png');
    }

    /**
     * 💰 Giá hiển thị (ưu tiên giá sale)
     */
    public function getDisplayPriceAttribute()
    {
        return ($this->sale_price && $this->sale_price > 0)
            ? $this->sale_price
            : $this->price;
    }

    /**
     * 🔥 Có đang giảm giá không?
     */
    public function getIsOnSaleAttribute()
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    /**
     * ⭐ Rating trung bình (đã duyệt)
     */
    public function getAverageRatingAttribute()
    {
        return round(
            $this->approvedReviews()->avg('rating') ?? 0,
            1
        );
    }

    /**
     * 🧮 Tổng số đánh giá đã duyệt
     */
    public function getReviewCountAttribute()
    {
        return $this->approvedReviews()->count();
    }

    /**
     * 📦 Trạng thái kho
     */
    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return 'Hết hàng';
        }

        if ($this->stock <= 5) {
            return 'Sắp hết';
        }

        return 'Còn hàng';
    }

    /**
     * 📅 Hạn sử dụng gần nhất (FIFO – chưa hết hạn – còn hàng)
     */
    public function getNearestExpiryAttribute()
    {
        return $this->stockHistories()
            ->whereNotNull('expiry_date')
            ->where('quantity_after', '>', 0)
            ->whereDate('expiry_date', '>=', now())
            ->orderBy('expiry_date')
            ->value('expiry_date');
    }

    /**
     * ⚠️ Trạng thái hạn sử dụng
     */
    public function getExpiryStatusAttribute()
    {
        $expiry = $this->nearest_expiry;

        if (!$expiry) {
            return 'Không có hạn';
        }

        $days = now()->diffInDays($expiry, false);

        if ($days < 0) {
            return 'Hết hạn';
        }

        if ($days <= 30) {
            return 'Sắp hết hạn';
        }

        return 'Còn hạn';
    }

    /**
     * ⏳ Số ngày còn lại trước khi hết hạn
     */
    public function getExpiryDaysLeftAttribute()
    {
        return $this->nearest_expiry
            ? now()->diffInDays($this->nearest_expiry, false)
            : null;
    }
}
