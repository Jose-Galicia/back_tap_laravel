<?php

namespace App\Models;

// Ya no necesitamos Laravel\Sanctum\HasApiTokens
use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Model implements AuthenticatableContract // Implementa la interfaz para la autenticación
{
    // Eliminamos HasApiTokens
    use HasFactory, Notifiable, Authenticatable; // Ya no necesitamos HasApiTokens

    /**
     * Define la conexión y la colección de MongoDB.
     */
    protected $connection = 'mongodb';
    protected $collection = 'users';

    /**
     * The attributes that are mass assignable.
     * * Necesario para usar métodos como create() o fill().
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profileId',
        'profile_image'
    ];

    /**
     * The attributes that should be hidden for serialization.
     * Atributos que deben ser ocultados cuando el modelo se convierte en una array o JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Definimos la relación con el modelo Profile
    public function profile()
    {
        return $this->belongsTo(Profile::class, 'profileId');
    }
}