<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Profile extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'profiles'; // Colección para los perfiles

    protected $fillable = [
        '_id',
        'name',
        'permissions',
    ];

    // Define el tipo de dato para el array de permisos
    protected function casts(): array
    {
        return [
            'permissions' => 'array',
        ];
    }

    // Relación inversa con el modelo User
    public function users()
    {
        return $this->hasMany(User::class, 'profileId');
    }
}