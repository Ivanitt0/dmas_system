<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Registrar extends Authenticatable
{
    use Notifiable;

    protected $table = 'registrar'; // ✅ Your custom table

    protected $fillable = [
        'name',
        'email',
        'role',
        'program',
        'password',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $primaryKey = 'id';
    public $incrementing = true;
}
