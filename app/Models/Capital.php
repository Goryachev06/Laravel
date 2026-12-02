<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;

class Capital extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'photo',
        'short_info',
        'detailed_info',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'user_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }   

    public function getCreatedAtAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('d.m.Y') : null;
    }
    public function getUpdatedAtAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('d.m.Y') : null;
    }

    protected static function booted()
    {
        static::creating(function (Capital $capital) {
            Gate::authorize('capital.create');

            abort_unless(
                auth()->check() &&
                $capital->user_id === auth()->id(),
                403
            );
        });

        static::updating(function (Capital $capital) {
            Gate::authorize('capital.update', $capital);
        });

        static::deleting(function (Capital $capital) {
            if ($capital->isForceDeleting()) {
                Gate::authorize('capital.forceDelete');
            } else {
                Gate::authorize('capital.delete', $capital);
            }
        });

        static::restoring(function (Capital $capital) {
            Gate::authorize('capital.restore');
        });
    }

}