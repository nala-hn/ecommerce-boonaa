<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'favorite_colors',
        'preferred_styles',
        'favorite_clothing_types',
        'preferred_fit',
        'preference_string',
    ];

    protected $casts = [
        'favorite_colors' => 'array',
        'preferred_styles' => 'array',
        'favorite_clothing_types' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
