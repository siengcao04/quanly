<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'quantity',
        'image',
        'category_id',
        'unit_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /**
     * Boot method để tự động tạo slug
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    /**
     * Quan hệ với Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Quan hệ với Unit
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Quan hệ với InventoryHistory
     */
    public function inventoryHistories()
    {
        return $this->hasMany(InventoryHistory::class);
    }

    /**
     * Kiểm tra sản phẩm sắp hết hàng
     */
    public function isLowStock($threshold = 5)
    {
        return $this->quantity < $threshold;
    }

    /**
     * Scope để lấy sản phẩm sắp hết hàng
     */
    public function scopeLowStock($query, $threshold = 5)
    {
        return $query->where('quantity', '<', $threshold);
    }
}
