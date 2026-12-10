<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'dbirth',
        'nickname',
        'profilePicture',
        'userType',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'dbirth'=>'date'
        ];
    }
    //one user can have many games
    public function games(){
        $this->hasMany(Game::class,"user_id");
    }
    //one user can have exatly one generated number
   public function random_numbers(){
    return $this->hasOne(RandomFolderNumber::class,"user_assigned");
   }
   public function receiver(){
    return $this->hasMany(Inbox::class,"receiver");
   }
   public function sender(){
    return $this->hasMany(Inbox::class,"sender");
   }
   public function settings(){
    return $this->hasOne(Settings::class,"user_of_setting","id");
   }
}
