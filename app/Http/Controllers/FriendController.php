<?php

namespace App\Http\Controllers;

use App\Models\Friend;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    public function index()
    {
        return view('friends', ['friends' => Friend::orderByDesc('interactions')->get()]);
    }

    public function store(Request $request)
    {
        Friend::create($request->validate(['name' => ['required', 'string', 'max:80']]));

        return back()->with('status', 'Social Link baru terbuka.');
    }

    public function meet(Friend $friend)
    {
        $before = $friend->rank;
        $friend->increment('interactions');
        $friend->update(['last_met_on' => today()]);

        $after = $friend->fresh()->rank;

        return back()->with('status', $after > $before
            ? "Social Link {$friend->name} naik ke rank $after!"
            : "Interaksi dengan {$friend->name} dicatat.");
    }

    public function destroy(Friend $friend)
    {
        $friend->delete();

        return back()->with('status', 'Social Link dihapus.');
    }
}
