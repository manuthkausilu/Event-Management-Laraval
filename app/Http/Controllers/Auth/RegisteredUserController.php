<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

// Spatie Role Model (optional, if you need to create/check roles here)
// use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the default Breeze registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle default Breeze registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Default Breeze register — no role by default here
        event(new Registered($user));
        Auth::login($user);

        return redirect(route('dashboard'));
    }

    /**
     * Show custom Normal User register form.
     */
    public function showUserRegisterForm(): View
    {
        return view('auth.register-user');
    }

    /**
     * Handle Normal User registration + role assign.
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // assign user role
        $user->assignRole('user'); 

        Auth::login($user);

        return redirect('/dashboard');
    }

    /**
     * Show Admin register form.
     */
    public function showAdminRegisterForm(): View
    {
        return view('auth.register-admin');
    }

    /**
     * Handle Admin registration + role assign.
     */
    public function storeAdmin(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('admin');

        Auth::login($user);

        return redirect('/admin/dashboard');
    }
}
