<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostalCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'postal_code',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($postalCode) {
            // Convert to uppercase and remove spaces
            $postalCode->postal_code = strtoupper(str_replace(' ', '', $postalCode->postal_code));
        });

        static::updating(function ($postalCode) {
            // Convert to uppercase and remove spaces
            $postalCode->postal_code = strtoupper(str_replace(' ', '', $postalCode->postal_code));
        });
    }

    // Scope for searching postal codes
    public function scopeSearch($query, $search)
    {
        return $query->where('postal_code', 'LIKE', "%{$search}%");
    }
}