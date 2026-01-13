<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //
    protected $fillable = [
        'ticket_id',
        'user_id',
        'document_type',
        'document_number',
        'card_holder',
        'card_type',
        'last_four_digits',
        'amount',
        'status',
        ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
