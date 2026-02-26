<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motorcycle extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'name_models',
        'type',
        'engine_cc',
        'stroke',
        'power',
        'price',
        'price_label',
        'description',
        'thumbnail',
        'is_active',
    ];

    protected $casts = [
        'price'     => 'integer',
        'power'     => 'float',
        'is_active' => 'boolean',
    ];

    // Relasi ke Brand
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    // Relasi ke semua gambar
    public function images()
    {
        return $this->hasMany(MotorcycleImage::class);
    }

    // Gambar utama
    public function primaryImage()
    {
        return $this->hasOne(MotorcycleImage::class)->where('is_primary', true);
    }

    // Accessor: tampilan harga
    public function getPriceDisplayAttribute(): string
    {
        return match ($this->price_label) {
            'prototype' => 'Prototype',
            'concept'   => 'Concept Only',
            default     => 'Rp ' . number_format($this->price, 0, ',', '.'),
        };
    }

    // Scope: motor aktif saja
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope: filter by tipe motor
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
