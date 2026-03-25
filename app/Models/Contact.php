<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'phone', 'email', 'message',
        'newsletter_consent', 'type', 'product_service_interest',
        'product_id', 'service_id', 'ip_address', 'status', 'notes',
    ];

    protected $casts = [
        'newsletter_consent' => 'boolean',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeContacts($query)
    {
        return $query->where('type', 'contact');
    }

    public function scopeQuotes($query)
    {
        return $query->where('type', 'quote');
    }
}
