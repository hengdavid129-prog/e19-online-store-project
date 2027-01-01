<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'address_type', 
        'country', 
        'province', 
        'district', 
        'commune', 
        'house_no', 
        'description', 
        'is_default'
    ];

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The address as display lines, empty parts dropped.
     */
    public function lines(): array
    {
        return array_filter([
            $this->house_no,
            $this->commune,
            $this->district,
            $this->province,
            $this->country,
        ]);
    }
}
