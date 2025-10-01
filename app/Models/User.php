<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\Access\Authorizable; // ← Add this

class User extends Authenticatable
{
    use HasFactory, Notifiable, Authorizable; // ← Add Authorizable here
    
    // Rest of your code...


    
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
 
     */
   

    /**
     * Get the attributes that should be cast.
     *
   
     */
    
    public function roles()
    {
        return $this->belongsToMany(Role:: class, 'role_user');
    }
    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }
    public function posts()
    {
        return $this->hasMany(Post:: class);
    }

  
}
