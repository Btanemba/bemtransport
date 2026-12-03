<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RfidCard extends Model
{
    use CrudTrait;

    public const STATUSES = [
        'unassigned' => 'Unassigned',
        'active' => 'Active',
        'blocked' => 'Blocked',
        'lost' => 'Lost',
        'stolen' => 'Stolen',
        'replaced' => 'Replaced',
    ];

    protected $fillable = ['person_id', 'card_number', 'card_uid', 'issued_at', 'blocked_at', 'status'];

    protected static function booted(): void
    {
        static::creating(function (RfidCard $card) {
            $userId = backpack_user()?->getAuthIdentifier() ?? Auth::id();
            $card->created_by = $userId;
            $card->updated_by = $userId;
        });

        static::updating(function (RfidCard $card) {
            $card->updated_by = backpack_user()?->getAuthIdentifier() ?? Auth::id();
        });
    }

    protected function casts(): array
    {
        return ['issued_at' => 'datetime', 'blocked_at' => 'datetime'];
    }

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function cardReports()
    {
        return $this->hasMany(CardReport::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function setCardNumberAttribute($value): void
    {
        $this->attributes['card_number'] = strtoupper(trim($value));
    }

    public function setCardUidAttribute($value): void
    {
        $this->attributes['card_uid'] = strtoupper(trim($value));
    }
}
