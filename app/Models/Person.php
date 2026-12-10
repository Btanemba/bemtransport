<?php

namespace App\Models;

use App\Support\ProfilePhoto;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use CrudTrait;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_MORE_INFO = 'more_info';
    public const STATUS_VISIT_OFFICE = 'visit_office';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING => 'Pending Approval',
        self::STATUS_APPROVED => 'Approved',
        self::STATUS_MORE_INFO => 'More Information Needed',
        self::STATUS_VISIT_OFFICE => 'Visit Office',
        self::STATUS_REJECTED => 'Rejected',
    ];

     protected $table = 'persons';

    protected $attributes = [
        'account_status' => self::STATUS_APPROVED,
    ];

    // account_status and its audit fields are intentionally NOT fillable:
    // they may only be changed through explicit admin actions.
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'county',
        'number',
        'identification_type',
        'national_id',
        'passport_number',
        'id_document',
        'country',
        'profile_photo',
    ];

    protected $casts = [
        'status_reviewed_at' => 'datetime',
    ];

    protected ?string $profilePhotoBeforeSave = null;

    protected static function booted(): void
    {
        static::saving(function (Person $person) {
            $person->profilePhotoBeforeSave = $person->getOriginal('profile_photo');
        });

        static::saved(function (Person $person) {
            $currentPhoto = $person->profile_photo;

            if ($person->profilePhotoBeforeSave !== $currentPhoto) {
                ProfilePhoto::deleteThumbnail($person->profilePhotoBeforeSave);

                if ($currentPhoto) {
                    ProfilePhoto::generateThumbnail($currentPhoto);
                }
            }

            $person->profilePhotoBeforeSave = null;
        });

        static::deleting(function (Person $person) {
            ProfilePhoto::deleteThumbnail($person->profile_photo);
        });
    }

    public function bemRoles()
    {
        return $this->belongsToMany(BemRole::class, 'bem_role_person');
    }

    public function rfidCards()
    {
        return $this->hasMany(RfidCard::class);
    }

    public function cardRequests()
    {
        return $this->hasMany(CardRequest::class);
    }

    public function cardReports()
    {
        return $this->hasMany(CardReport::class);
    }

    public function passengerPasses()
    {
        return $this->hasMany(PassengerPass::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getAccountStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->account_status] ?? ucfirst((string) $this->account_status);
    }

    public function statusReviewedBy()
    {
        return $this->belongsTo(User::class, 'status_reviewed_by');
    }

    public function isApproved(): bool
    {
        return $this->account_status === self::STATUS_APPROVED;
    }

    public function isPassenger(): bool
    {
        return $this->bemRoles()->where('code', 'PSG')->exists();
    }

    public function user()
{
    return $this->hasOne(User::class);
}
}
