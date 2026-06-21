<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\UpdateCustomerProfileRequest;
use App\Http\Requests\Customer\UpdateCustomerPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil customer yang sedang login.
     * Eager load relasi customer agar data alamat tersedia.
     */
    public function show(): View
    {
        $user = Auth::user()->load('customer');

        // Statistik ringkas untuk tampilan kartu profil
        $stats = [
            'total_orders'    => $user->customer?->orders()->count() ?? 0,
            'finished_orders' => $user->customer?->orders()->where('status', 'finished')->count() ?? 0,
            'pending_orders'  => $user->customer?->orders()->whereIn('status', ['pending', 'received', 'washing', 'ironing'])->count() ?? 0,
        ];

        return view('customer.profile', compact('user', 'stats'));
    }

    /**
     * Simpan perubahan data profil:
     * - name, email → tabel users
     * - phone        → tabel users
     * - address      → tabel customers
     * Reset email_verified_at jika email berubah.
     */
    public function update(UpdateCustomerProfileRequest $request): RedirectResponse
    {
        $user = Auth::user();

        // Update kolom di tabel users
        $user->name  = $request->name;
        $user->phone = $request->phone;

        // Jika email berubah, reset verifikasi
        if ($user->email !== $request->email) {
            $user->email              = $request->email;
            $user->email_verified_at  = null;
        }

        $user->save();

        // Update alamat di tabel customers
        if ($user->customer) {
            $user->customer->update(['address' => $request->address]);
        }

        return redirect()->route('customer.profile')
            ->with('success_profile', 'Profil berhasil diperbarui.');
    }

    /**
     * Ganti password customer.
     * Validasi: current_password, password baru (min 8, huruf besar+kecil+angka), konfirmasi.
     */
    public function updatePassword(UpdateCustomerPasswordRequest $request): RedirectResponse
    {
        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('customer.profile')
            ->with('success_password', 'Password berhasil diubah. Silakan login dengan password baru Anda.');
    }
}
