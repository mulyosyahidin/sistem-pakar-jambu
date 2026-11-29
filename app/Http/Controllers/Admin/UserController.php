<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\FileService;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = User::withCount('diagnosa')->where('role', UserRole::USER->value)->latest()->paginate(10);

        return view('admin.users.index', compact('data'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $this->pastikanRoleUser($user);

        $user->loadCount('diagnosa');
        $user->load('diagnosa.hama');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $this->pastikanRoleUser($user);

        // Riwayat diagnosa user ikut terhapus lewat foreign key (CASCADE)
        $user->delete();

        if ($user->profile_picture) {
            FileService::delete($user->profile_picture);
        }

        return redirect()
            ->route('admin.users.index')
            ->withSuccess('Berhasil menghapus data user');
    }

    /**
     * Halaman ini hanya untuk mengelola akun dengan role user (bukan admin)
     */
    private function pastikanRoleUser(User $user): void
    {
        abort_if($user->role !== UserRole::USER->value, 404);
    }
}
