<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'stock',
        'price',
        'image',
        'active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function reports()
    {
        return $this->belongsToMany(Report::class)
            ->withPivot('quantity', 'price', 'subtotal')
            ->withTimestamps();
    }
}
