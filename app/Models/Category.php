<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'thumbnail',
        'is_active',
        'canonical_url',
        'meta_title',
        'meta_description',
        'created_by', // must be fillable
    ];

    protected static function booted()
    {
        static::creating(function ($category) {
            if (auth()->check()) {
                $category->created_by = auth()->id(); // automatically set
            }
        });
    }
}