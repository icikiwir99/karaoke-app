<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'unit',
        'purchase_price',
        'selling_price',
        'stock',
        'min_stock',
        'alcohol_content',
        'image',
        'description',
        'is_active',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'stock' => 'integer',
        'min_stock' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::updating(function (Product $product) {
            if ((float) $product->selling_price < 0) {
                throw new \RuntimeException('DATABASE ERROR: Harga item tidak boleh bernilai negatif!');
            }

            if ($product->isDirty('selling_price')) {
                $version = \Illuminate\Support\Facades\DB::selectOne('SELECT VERSION() as v')->v ?? '';
                if (stripos($version, 'TiDB') !== false || !in_array(\Illuminate\Support\Facades\DB::getDriverName(), ['mysql', 'mariadb'], true)) {
                    $old = (float) $product->getOriginal('selling_price');
                    $new = (float) $product->selling_price;
                    $isDrop = $new < $old;
                    DbAuditLog::create([
                        'table_name' => 'products',
                        'record_id' => $product->id,
                        'event_type' => 'UPDATE',
                        'risk_level' => $isDrop ? 'CRITICAL' : 'WARNING',
                        'reason' => $isDrop
                            ? 'Peringatan Potensi Rugi: Harga "' . $product->name . '" diturunkan dari Rp ' . number_format($old, 0, ',', '.') . ' menjadi Rp ' . number_format($new, 0, ',', '.')
                            : 'Perubahan Harga Normal: Harga "' . $product->name . '" dinaikkan dari Rp ' . number_format($old, 0, ',', '.') . ' menjadi Rp ' . number_format($new, 0, ',', '.'),
                        'old_price' => $old,
                        'new_price' => $new,
                        'created_at' => now(),
                    ]);
                }
            }
        });
    }

    public function packageItems()
    {
        return $this->hasMany(PackageItem::class);
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function getMarginAttribute(): float
    {
        return (float) ($this->selling_price - $this->purchase_price);
    }

    public function getMarginPercentageAttribute(): float
    {
        if ($this->purchase_price > 0) {
            return round((($this->selling_price - $this->purchase_price) / $this->purchase_price) * 100, 1);
        }
        return 100.0;
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->selling_price, 0, ',', '.');
    }

    public function getFormattedPurchasePriceAttribute(): string
    {
        return 'Rp ' . number_format($this->purchase_price, 0, ',', '.');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        if (str_contains($this->image, 'res.cloudinary.com') && str_contains($this->image, '/upload/')) {
            return str_replace('/upload/', '/upload/w_400,h_400,c_fill,q_auto,f_auto/', $this->image);
        }

        if (str_starts_with($this->image, 'data:image') || str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, '/')) {
            return $this->image;
        }

        return asset($this->image);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAlcohol($query)
    {
        return $query->where('category', 'alcohol');
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }
}
