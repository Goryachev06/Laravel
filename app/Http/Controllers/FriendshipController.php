<?php

namespace App\Http\Controllers;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class FriendshipController extends Controller
{
    public function store(Request $request,User $user): RedirectResponse
    {
        abort_if($request->user()->id === $user->id,422,'Нельзя добавить себя в друзья');

        Friendship::firstOrCreate([
            'user_id' => $request->user()->id,
            'friend_id' => $user->id,
        ]);

        return back()->with(
            'success',
            'Пользователь добавлен в друзья'
        );
    }
    public function destroy(Request $request,User $user): RedirectResponse
    {
        $friendship = Friendship::where(
            'user_id', $request->user()->id
        )->where(
            'friend_id', $user->id
        )->first();

        if ($friendship) {
            $friendship->delete();
        }

        return back()->with(
            'success',
            'Пользователь удалён из друзей'
        );
    }
}
