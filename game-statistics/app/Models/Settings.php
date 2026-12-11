<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Settings extends Model
{
    use HasFactory,Notifiable;
    protected $table="settings";
    protected $fillable = [
        "user_of_setting",
        "default_picture_upload_folder",
        "new_picture_upload_folder",
        "default_file_upload_folder",
        "new_file_upload_folder",
        "confirm_picture_folder_update",
        "confirm_file_upload_folder"
    ];
    public function users(){
        return $this->belongsTo(User::class,"user_of_setting","id");
    }
    protected $casts = [
        "user_of_setting"=>'integer',
        "default_picture_upload_folder"=>'string',
        "new_picture_upload_folder"=>'string',
        "default_file_upload_folder"=>'string',
        "confirm_picture_folder_update"=>'integer',
        "confirm_file_upload_folder"=>'integer'
    ];
}
