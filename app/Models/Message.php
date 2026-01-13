<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
/**
* @property \App\Models\User $user
*/
class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'message',
    ];

    // RELACIÓN CON USUARIO
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // RELACIÓN CON TICKET
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    

}
