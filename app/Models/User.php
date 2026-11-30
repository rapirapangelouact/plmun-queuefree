<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'window_name', 'service_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
