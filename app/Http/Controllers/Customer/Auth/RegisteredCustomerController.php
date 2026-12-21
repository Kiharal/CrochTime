<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredCustomerController extends Controller
{
    public function create(): View
    {
        $customer = new Customer();
        return view('customer.auth.register', compact('customer'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Customer::class],
            'instagram' => ['nullable', 'string', 'max:30', 'unique:'.Customer::class],
            'phone' => ['required', 'string', 'min:10', 'max:20', 'unique:'.Customer::class],
            'password' => ['required', 'confirmed', Rules\Password::default()],
        ]);

        $customer = Customer::create($validated);

        // Fires the listener that sends the verification email (Customer::sendEmailVerificationNotification).
        event(new Registered($customer));

        return redirect()->route('customer.verification.notice');
    }
}
