<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Etudiant extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'first_name',
        'gender',
        'promotion',
        'email',
        'password',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function publications()
    {
        return $this->hasMany(Publication::class);
    }

}