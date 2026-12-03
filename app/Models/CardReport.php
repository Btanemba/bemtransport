<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class CardReport extends Model
{
    use CrudTrait;

    public const REASONS = [
        'missing' => 'Missing',
        'stolen' => 'Stolen',
    ];

    /** Card status applied when a report is submitted for each reason. */
    public const REASON_STATUSES = [
        'missing' => 'lost',
        'stolen' => 'stolen',
    ];

    protected $fillable = ['person_id', 'rfid_card_id', 'reason', 'note', 'reviewed_by', 'reviewed_at'];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function rfidCard()
    {
        return $this->belongsTo(RfidCard::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
