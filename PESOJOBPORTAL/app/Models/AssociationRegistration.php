<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssociationRegistration extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'association_name',
        'request_type',
        'contact_person',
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
