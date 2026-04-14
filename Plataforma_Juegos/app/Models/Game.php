<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Game extends Model
{
    protected $fillable = [
        'title',
        'description',
        'slug',
        'path'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($game) {
            $game->slug = Str::slug($game->title);
        });
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getUrlAttribute()
    {
        return url('/jugar/' . $this->slug);
    }

    public function getGamePathAttribute()
    {
        return asset($this->path . '/index.html');
    }
}