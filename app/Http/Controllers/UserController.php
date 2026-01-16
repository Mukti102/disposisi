<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

use function Laravel\Prompts\alert;
use function PHPUnit\Framework\isEmpty;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('pages.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|min:5',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required',
            'phone'    => 'nullable|unique:users,phone',
            'avatar'   => 'nullable|image|mimes:jpg,png|max:2048',
            'password' => 'required|min:5',
        ]);

        try {
            if ($request->avatar) {
                $validated['avatar'] = $request->file('avatar')->store('avatars', 'public') ?? '';
            }
            $validated['password'] = Hash::make($validated['password']);

            User::create($validated);

            toastify()->success('User Berhasil Ditambahkan');

            return back()->with('success', 'User berhasil ditambahkan');
        } catch (Exception $e) {
            toastify()->error('User Gagal Ditambahkan');
            return back()->with('error', 'Gagal menambahkan user');
        }
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|min:5',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role'     => 'required',
            'phone'    => 'nullable|unique:users,phone,' . $user->id,
            'avatar'   => 'nullable|image|mimes:jpg,png|max:2048',
            'password' => 'nullable|min:5',
        ]);

        try {
            // update avatar
            if ($request->hasFile('avatar')) {
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
                $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            // update password jika diisi
            if ($request->filled('password')) {
                $validated['password'] = Hash::make($request->password);
            } else {
                unset($validated['password']);
            }

            $user->update($validated);

            toastify()->success('User Berhasil Diperbarui');

            return back()->with('success', 'User berhasil diperbarui');
        } catch (Exception $e) {
            toastify()->error('User Gagal Diperbarui');
            return back()->with('error', 'Gagal memperbarui user');
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->delete();

            toastify()->success('User Berhasil Di Hapus');

            return back()->with('success', 'User berhasil dihapus');
        } catch (Exception $e) {
            toastify()->error('User Gagal Dihapus');
            return back()->with('error', 'Gagal menghapus user');
        }
    }
}
