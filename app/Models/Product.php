<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Product extends Model
{
    protected $table = 'products';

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
        'description'
    ];

    /* =======================
     |  RELATIONSHIPS
     ======================= */

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /* =======================
     |  ACCESSORS
     ======================= */

    /**
     * Lấy URL ảnh chính của sản phẩm
     * - Kiểm tra tồn tại file trong public/uploads/products/main
     * - Fallback ảnh mặc định nếu không có
     */
    public function getImageUrlAttribute()
    {
        // Không có tên ảnh trong DB
        if (empty($this->image)) {
            return asset('images/no-image.png');
        }

        // Đường dẫn vật lý tới file
        $path = public_path('uploads/products/main/' . $this->image);

        // File tồn tại → trả về URL
        if (File::exists($path)) {
            return asset('uploads/products/main/' . $this->image);
        }

        // File không tồn tại → ảnh mặc định
        return asset('images/no-image.png');
    }

    /**
     * Lấy giá hiển thị (ưu tiên giá sale)
     */
    public function getDisplayPriceAttribute()
    {
        return $this->sale_price && $this->sale_price > 0
            ? $this->sale_price
            : $this->price;
    }
}
