<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donatur extends Model
{
    use HasFactory;

    // Kalau mau tetap bebas assign field, ini oke
    protected $guarded = [];

    // Casts agar otomatis dikonversi
    protected $casts = [
        'statusPay' => 'boolean',
        'nominal'   => 'integer',
        'campaign_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke Campaign
    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    // (Opsional) Relasi ke User (kalau ada kolom user_id)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
