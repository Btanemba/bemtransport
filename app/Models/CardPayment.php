<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardPayment extends Model
{
    protected $fillable = [
        'card_request_id', 'amount', 'currency', 'method', 'status', 'reference', 'confirmed_by', 'confirmed_at',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'confirmed_at' => 'datetime'];
    }

    public function cardRequest()
    {
        return $this->belongsTo(CardRequest::class);
    }

    public function confirmer()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
