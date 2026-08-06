<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;
    
    protected $table = 'db_inventory_users';
    protected $primaryKey = 'id_user';
    protected $fillable = [
        'nama', 'username', 'password', 'level', 'status'
    ];
    
    protected $hidden = [
        'password',
    ];
}   