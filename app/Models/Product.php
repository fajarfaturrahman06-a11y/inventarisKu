<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi lewat mass assignment
     * (Product::create([...]) / $product->update([...])).
     */
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'price',
        'stock',
        'min_stock',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
        'min_stock' => 'integer',
    ];

    /** Setiap produk milik satu kategori. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Stok menipis jika stok <= batas minimum. */
    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    /** Nilai total persediaan produk ini (harga x stok). */
    public function getStockValueAttribute(): int
    {
        return $this->price * $this->stock;
    }

    /**
     * Scope pencarian: Product::search('kopi')->get()
     * Mencari di nama, SKU, dan deskripsi.
     */
    public function scopeSearch($query, ?string $keyword)
    {
        if (! $keyword) {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
                ->orWhere('sku', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%");
        });
    }
}
