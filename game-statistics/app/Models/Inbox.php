<?php

namespace App\Models;

use Carbon\Carbon;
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
    public function receivers(){
        return $this->belongsTo(User::class,'receiver','id');
    }
    public function updateDate(){
        //need sql format date
        return date("Y-m-d H:i:s");
    }



    protected $casts = [
        "message_recieved"=>'datetime',
        "message"=>AsHtmlString::class,
        "message_sent"=>'datetime',
    ];
}
