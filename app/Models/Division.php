<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Division extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'color',
        'head',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($division) {
            if (empty($division->slug)) {
                $division->slug = Str::slug($division->name);
            }
        });
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function getTotalActivitiesAttribute()
    {
        return $this->activities()->count();
    }

    public function getApprovedActivitiesAttribute()
    {
        return $this->activities()->where('approval_status', 'approved')->count();
    }
}