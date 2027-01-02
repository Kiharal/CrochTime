<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;


class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('customer.auth.login');
    }

    public function store(LoginRequest $request)
    {
       $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        
        if (Auth::guard('customer')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('launch'));
        }
        
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __('auth.failed')]);
        

    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();

        // Deliberately not session()->invalidate(): that flushes the whole session and
        // would also log this browser out of the manufacturer guard.
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('launch');
    }
}
