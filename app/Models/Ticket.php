<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Ticket extends Model
{
    //
    protected $fillable = [
        'form_id',
        'user_id',
        'technician_id',
        'status',
        'priority',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    protected static function booted()
    {
        static::creating(function ($ticket) {
            $ticket->start_date = Carbon::now();
        });

        static::updating(function ($ticket) {
            if ($ticket->status === 'reparado' && is_null($ticket->end_date)) {
                $ticket->end_date = Carbon::now();
            }
        });
    }

    public function report()
    {
        return $this->hasOne(Report::class);
    }

    public function payment()
{
    return $this->hasOne(Payment::class);
}

}
