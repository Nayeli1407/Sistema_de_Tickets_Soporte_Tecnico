<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Report extends Model
{
    //
    protected $fillable = [
        'ticket_id',
        'technician_id',
        'description',
        'waiting_reason',
        'total',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function products()
{
    return $this->belongsToMany(Product::class, 'product_report')
        ->withPivot(['quantity', 'price', 'subtotal'])
        ->withTimestamps();
}

    protected static function booted()
{
    static::creating(function ($report) {
        if (Auth::check()) {
            $report->technician_id = Auth::id();
        }
    });
}


public function getTotalAttribute()
{
    return $this->products->sum('pivot.subtotal');
}


}

