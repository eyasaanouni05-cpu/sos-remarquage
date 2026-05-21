<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TowingProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $role = $request->get('role');

        if (!$role || !in_array($role, ['client', 'towing'])) {
            return view('auth.role-selection');
        }

        return view('auth.register', compact('role'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['nullable', 'in:client,towing'],
        ]);

        $role = $request->input('role', 'client');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
        ]);

        if ($user->role === 'towing') {
            TowingProfile::create([
                'user_id' => $user->id,
                'company_name' => $request->name . ' Remorquage',
                'siret_number' => '00000000' . rand(100000, 999999), // Mock SIRET unique
                'address' => 'Tunis, Tunisie',
                'latitude' => 36.8065,  // Tunis default coordinates
                'longitude' => 10.1815,
                'base_price' => 50.00,
                'price_per_km' => 2.50,
                'is_available' => false,
                'is_verified' => false
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
