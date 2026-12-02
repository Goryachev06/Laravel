<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Friendship extends Model
{
    protected $table = 'friendships';

    protected $fillable = [
        'user_id',
        'friend_id',
    ];

    protected static function booted()
    {
        static::created(function (Friendship $friendship) {

            if ($friendship->user_id !== $friendship->friend_id) {
                Friendship::firstOrCreate([
                    'user_id' => $friendship->friend_id,
                    'friend_id' => $friendship->user_id,
                ]);
            }
        });
        static::deleted(function (Friendship $friendship) {

            $reverse = Friendship::where(
                'user_id', $friendship->friend_id
            )->where(
                'friend_id', $friendship->user_id
            )->first();

            if ($reverse) {
                $reverse->delete();
            }
        });
    }
}
