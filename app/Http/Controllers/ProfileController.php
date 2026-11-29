<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\FileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profil.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->safe()->only(['name', 'email']));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Password hanya diganti jika diisi (di-hash otomatis lewat cast 'hashed' pada model User)
        if ($request->filled('password')) {
            $user->password = $request->validated('password');
        }

        $user->save();

        $profilePicture = FileService::upload('file');

        if ($profilePicture) {
            $fotoLama = $user->profile_picture;

            $user->update([
                'profile_picture' => $profilePicture['file_path'],
            ]);

            if ($fotoLama) {
                FileService::delete($fotoLama);
            }
        }

        return Redirect::route('profil.edit')->with('success', 'Berhasil memperbarui profil');
    }

    public function deleteProfilePicture(Request $request)
    {
        $profilePicturePath = $request->user()->profile_picture;
        if ($profilePicturePath) {
            FileService::delete($profilePicturePath);

            $request->user()->update([
                'profile_picture' => null,
            ]);
        }

        return Redirect::route('profil.edit')->with('success', 'Berhasil menghapus foto profil');
    }
}
