<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Inbox extends Model
{

    use HasFactory,Notifiable;
    protected $table="inbox";
    protected $fillable = [
        "subject",
        "message",
        "sender",
        "receiver",
        "message_sent",
        "message_recieved"
    ];
    public function senders(){
        return $this->belongsTo(User::class,"id");
    }
    public function receivers(){
        return $this->belongsTo(User::class,"id");
    }
    protected $casts = [
        "message_recieved"=>'datetime'
    ];
}
