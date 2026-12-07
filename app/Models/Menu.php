<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'category', 'name', 'description', 'price',
        'is_available', 'is_recommended', 'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_available' => 'boolean',
            'is_recommended' => 'boolean',
        ];
    }

    /** Hanya menu yang stoknya tersedia. */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /** Hanya menu rekomendasi (3 menu di halaman utama). */
    public function scopeRecommended($query)
    {
        return $query->where('is_recommended', true);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /** URL foto menu (public/images/menu/<file>), atau null kalau tidak ada foto. */
    public function imageUrl(): ?string
    {
        return menu_image_url($this->image);
    }
}
