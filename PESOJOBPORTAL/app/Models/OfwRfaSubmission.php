<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfwRfaSubmission extends Model
{
    protected $fillable = [
        'user_id',
        'e_cares_ticket_number',
        'status',
        'form_data',
        'documents',
    ];

    protected function casts(): array
    {
        return [
            'form_data' => 'array',
            'documents' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
