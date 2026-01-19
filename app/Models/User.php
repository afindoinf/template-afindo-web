<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'mstuser';

    protected $primaryKey = 'IDUser'; // or null

    public $timestamps = false;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'IDUser',
        'NamaLengkap',
        'Alamat',
        'AlamatUser', // Keeping it just in case, but Alamat is the correct one per migration
        'NIP',
        'Username',
        'NoHP',
        'IsAktif',
        'KodeLevel',
        'Email',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'Password',
        // 'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->Password;
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    public function aksesLevel()
    {
        return $this->belongsTo(AksesLevel::class, 'KodeLevel', 'KodeLevel');
    }
}
