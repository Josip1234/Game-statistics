<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class RandomFolderNumber extends Model
{
    use HasFactory,Notifiable;

    protected $table="random_folder_numbers";
    protected $fillable = [
        "random_number",
        "mark_of_assignment",
        "user_assigned"
    ];
    public function users(){
        return $this->belongsTo(User::class);
    }
}
