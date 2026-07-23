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
     * atribut yang dapat diisi secara mass-assignment 
     * mass-assignable adalah kolom-kolom yang dapat diisi secara langsung melalui metode create() atau update() pada model.
     *
     * @var list<string>
     */
    // fillable adalah properti yang digunakan untuk menentukan kolom-kolom mana saja yang dapat diisi secara mass-assignment. 
    //Dengan mendeklarasikan kolom-kolom ini, kita dapat melindungi kolom-kolom sensitif dari pengisian massal yang tidak diinginkan.
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * atribut ini akan disembunyikan untuk array atau JSON.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * default atribut untuk model.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'user',
    ];

    /**
     * deklarasikan tipe data untuk atribut tertentu.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
        ];
    }
}
