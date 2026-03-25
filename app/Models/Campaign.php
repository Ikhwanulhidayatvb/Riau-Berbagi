<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Campaign extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'price'       => 'integer',
        'collected'   => 'integer',
        'statusAktif' => 'boolean',
        'time'        => 'datetime',
    ];

    // otomatis ikut di-json
    protected $appends = ['progress', 'maps_link'];

    // URL gambar penuh
    protected function img(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if (!$value) return null;

                // sudah URL penuh?
                if (preg_match('#^https?://#i', $value)) return $value;

                // handle nilai "img/foo.jpg" atau "storage/..."
                if (str_starts_with($value, 'img/') || str_starts_with($value, '/img/')) {
                    return rtrim(config('app.url'), '/') . '/' . ltrim($value, '/');
                }
                if (str_starts_with($value, 'storage/') || str_starts_with($value, '/storage/')) {
                    return rtrim(config('app.url'), '/') . '/' . ltrim($value, '/');
                }

                // default: simpan nama file saja → berada di public/img
                return rtrim(config('app.url'), '/') . '/img/' . ltrim($value, '/');
            },
            set: fn($value) => $value ? basename($value) : null,
        );
    }

    // Link Maps final: pakai maps_url, kalau kosong bikin dari address
    protected function mapsLink(): Attribute
    {
        return Attribute::make(
            get: fn() =>
            $this->maps_url
                ?: ($this->address
                    ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($this->address)
                    : null)
        );
    }

    // progress dalam persen
    public function getProgressAttribute(): int
    {
        $goal = max(1, (int) $this->price);
        return (int) min(100, max(0, round(((int)$this->collected / $goal) * 100)));
    }

    // Relasi
    public function donaturs()
    {
        return $this->hasMany(\App\Models\Donatur::class, 'campaign_id', 'id');
    }

    public function withdraw()
    {
        return $this->hasMany(Withdraw::class);
    }

    // Scope active
    public function scopeActive($q)
    {
        return $q->where('statusAktif', true);
    }

    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class, 'category_id');
    }
    public function images()
    {
        return $this->hasMany(\App\Models\CampaignImage::class);
    }
}
