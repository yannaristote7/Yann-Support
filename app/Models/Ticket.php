<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['user_id', 'service_id', 'subject', 'message', 'status'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function service() {
        return $this->belongsTo(Service::class);
    }

    public function attachments()
{
    return $this->hasMany(TicketAttachment::class);
}

public function responses()
{
    return $this->hasMany(TicketResponse::class);
}
 


}

