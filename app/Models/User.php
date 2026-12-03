<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'person_id',
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];



    /**
     * Get the attributes that should be cast.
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

    public function person()
{
    return $this->belongsTo(Person::class);
}

    public function hasAdministratorRole(): bool
    {
        return $this->person?->bemRoles()->where('code', 'ADM')->exists() ?? false;
    }

    /**
     * Avatar shown in the admin panel (see backpack.base.avatar_type).
     * Uses the person's uploaded profile photo; falls back to the
     * first-letter placeholder when there is none.
     */
    public function avatar(): ?string
    {
        $photo = $this->person?->profile_photo;

        if (! $photo) {
            return null;
        }

        try {
            return Storage::disk('local')->temporaryUrl($photo, now()->addMinutes(5));
        } catch (\Throwable) {
            return null;
        }
    }
}
