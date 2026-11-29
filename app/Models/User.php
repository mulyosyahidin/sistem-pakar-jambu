<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_picture',
    ];

    /**
     * The attributes that should be hidden for serialization.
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
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the diagnosa for the user.
     */
    public function diagnosa(): HasMany
    {
        return $this->hasMany(Diagnosa::class);
    }

    public function profilePictureUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->profile_picture
                    ? asset($this->profile_picture)
                    : $this->avatarInisial();
            }
        );
    }

    /**
     * Avatar default berupa inisial nama (SVG, dibuat lokal tanpa layanan eksternal)
     */
    protected function avatarInisial(): string
    {
        $inisial = collect(preg_split('/\s+/', trim((string) $this->name)))
            ->filter()
            ->take(2)
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode('');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64">'
            .'<rect width="64" height="64" fill="#EBF4FF"/>'
            .'<text x="50%" y="50%" dy=".1em" fill="#7F9CF5" font-family="Helvetica, Arial, sans-serif" '
            .'font-size="26" text-anchor="middle" dominant-baseline="middle">'
            .e($inisial ?: '?')
            .'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
