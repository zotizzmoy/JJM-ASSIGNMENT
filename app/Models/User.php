<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
    'name',
    'email',
    'username',
    'password',
    'status'
];

protected $hidden = [
    'password',
];

public function roles()
{
    return $this->belongsToMany(Role::class, 'user_roles')
                ->withTimestamps();
}
}
