<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Tampilkan profile + form edit
     */
    public function index()
    {
        $user = Auth::user();
        return view('profile.profile', compact('user'));
    }

    /**
     * Update data user
     */
    public function update(Request $request, string $id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->id != $id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'no_hp' => 'required|string|max:15',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ]);

        $data = $request->only([
            'name',
            'username',
            'no_hp',
            'email',
        ]);

        if ($request->filled('new_password')) {
            $request->validate([
                'new_password' => 'required|min:6|confirmed',
            ]);

            $data['password'] = $request->new_password;
        }

        $user->update($data);

        return redirect()->route('profile.index')->with('success', 'Akun berhasil diperbarui!');
    }

    public function verifyPassword(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required'
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error_password', 'Password lama tidak sesuai!');
        }

        return back()->with('verified', true);
    }
}
