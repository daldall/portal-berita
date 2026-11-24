<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $profile = Profile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'age' => 25,
                'bio' => 'Penulis dan kontributor berita teknologi.',
                'address' => 'Indonesia',
                'profession' => 'Jurnalis Teknologi',
                'photo_profile' => 'default.png',
            ]
        );

        return view('profile.edit', compact('profile', 'user'));
    }

    public function update(Request $request, $id)
    {
        $profile = Profile::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:15|max:120',
            'profession' => 'required|string|max:120',
            'bio' => 'required|string|max:1000',
            'address' => 'required|string|max:255',
            'photo_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        // Update user name
        $user = Auth::user();
        $user->name = $request->name;
        $user->save();

        $profile->age = $request->age;
        $profile->profession = trim($request->profession);
        $profile->bio = $request->bio;
        $profile->address = $request->address;

        if ($request->hasFile('photo_profile')) {
            if ($profile->photo_profile && $profile->photo_profile !== 'default.png') {
                ImageService::delete($profile->photo_profile, 'uploads/profile');
            }
            $profile->photo_profile = ImageService::uploadAsWebp($request->file('photo_profile'), 'uploads/profile');
        }

        $profile->save();

        return redirect()->route('profile.edit')->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
