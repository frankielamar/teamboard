<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AvatarController extends Controller
{
    /** Photos live in private storage, so they are only served to logged-in staff. */
    public function show(User $user)
    {
        abort_unless($user->avatar_path && Storage::exists($user->avatar_path), 404);

        return Storage::response($user->avatar_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=5000,max_height=5000'],
        ]);

        $user = $request->user();
        $path = $request->file('photo')->store('avatars');

        if ($user->avatar_path) {
            Storage::delete($user->avatar_path);
        }

        $user->avatar_path = $path;
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profile photo updated.');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        if ($user->avatar_path) {
            Storage::delete($user->avatar_path);
            $user->avatar_path = null;
            $user->save();
        }

        return redirect()->route('profile.edit')->with('success', 'Profile photo removed.');
    }
}
