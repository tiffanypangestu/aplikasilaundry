<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        if ($user->role === 'customer') {
            $user->load('customer');
            $stats = [
                'total_orders'    => $user->customer?->orders()->count() ?? 0,
                'finished_orders' => $user->customer?->orders()->where('status', 'finished')->count() ?? 0,
                'pending_orders'  => $user->customer?->orders()->whereIn('status', ['pending', 'received', 'washing', 'ironing'])->count() ?? 0,
            ];
            return view('customer.profile', [
                'user' => $user,
                'stats' => $stats,
            ]);
        }

        if ($user->role === 'employee') {
            $user->load('employee');
            $processedOrdersCount = \App\Models\LaundryStatus::where('updated_by', $user->id)
                ->distinct('order_id')
                ->count('order_id');
                
            $finishedOrdersCount = \App\Models\LaundryStatus::where('updated_by', $user->id)
                ->where('process_status', 'finished')
                ->distinct('order_id')
                ->count('order_id');

            $stats = [
                'processed' => $processedOrdersCount,
                'finished'  => $finishedOrdersCount,
            ];

            return view('employee.profile', [
                'user'  => $user,
                'stats' => $stats,
            ]);
        }

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // Update customer address if applies
        if ($user->role === 'customer') {
            if ($user->customer) {
                $user->customer->update([
                    'address' => $request->address
                ]);
            } else {
                \App\Models\Customer::create([
                    'user_id' => $user->id,
                    'address' => $request->address
                ]);
            }
        }

        return Redirect::back()->with('status', 'profile-updated');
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
