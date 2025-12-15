<?php

namespace App\Models;

use Firebase\JWT\JWT;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'id',
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Método para crear un token JWT para el usuario
    // Eventualemente, esto se podría borrar con otro token personalizable
    public function createJwtToken($request)
    {
        $payload = [
            'sub' => $this->id,
            'email' => $this->email,
            'name' => $this->name,
            'iat' => now()->timestamp,
            'exp' => now()->addHours(1)->timestamp,
        ];

        $jwt = JWT::encode($payload, env('JWT_SECRET'), 'HS256');

        // Guardar hash en DB usando HasApiTokens
        $this->tokens()->create([
            'name' => $request->userAgent() ?? 'Unknown device',
            'token' => hash('sha256', $jwt),
            'abilities' => ['*'],
            'expires_at' => now()->addHours(1),
        ]);

        return $jwt;
    }

    /**
     * Revocar un token JWT específico
     */
    public function revokeJwt($jwt)
    {
        $hashed = hash('sha256', $jwt);
        $this->tokens()->where('token', $hashed)->delete();
    }
}
