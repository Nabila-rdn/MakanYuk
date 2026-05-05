<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
{
    $user = $request->user();

    // 1. Update data dasar di tabel users (Nama & Email)
    $user->fill($request->validated());

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();

    // 2. Update atau Buat data di tabel profil (Sesuai skema image_560bc3.png)
    $user->profil()->updateOrCreate(
        ['id_pengguna' => $user->id],
        [
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'bio' => $request->bio,
        ]
    );

    // 3. Logika Upload Foto Profil (Jika ada file yang diunggah)
    if ($request->hasFile('foto')) {
        // Hapus foto lama jika ada untuk menghemat penyimpanan
        if ($user->profil && $user->profil->foto) {
            Storage::delete('public/profil/' . $user->profil->foto);
        }

        $file = $request->file('foto');
        $nama_file = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
        $file->storeAs('public/profil', $nama_file);

        $user->profil()->update(['foto' => $nama_file]);
    }

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
}

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
