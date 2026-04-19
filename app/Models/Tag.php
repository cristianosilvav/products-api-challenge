<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    protected $fillable = [
        'uuid',
        'name'
    ];

    protected static function booted(): void
    {
        static::creating(function ($tag) {

            if (!$tag->uuid) {
                $tag->uuid = (string) Str::uuid();
            }

        });
    }

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}