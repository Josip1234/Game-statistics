<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsHtmlString;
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
        "message_received"
    ];
    public function senders(){
        return $this->belongsTo(User::class,'sender','id');
    }

    protected $casts = [
        "message_recieved"=>'datetime',
        "message"=>AsHtmlString::class,
    ];
}
