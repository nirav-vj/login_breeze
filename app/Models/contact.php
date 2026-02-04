<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
        'address',
        'interests',
        'skills',
        'skills',
        'images',
        'user_id'
    ];

    /**
     * Get the user that owns the contact.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    protected $casts = [
        'interests' => 'array',
        'skills' => 'array',
        'images' => 'array',
    ];
}
