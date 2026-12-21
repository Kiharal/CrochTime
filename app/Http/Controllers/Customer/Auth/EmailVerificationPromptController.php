<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|View
    {
        return $request->user('customer')->hasVerifiedEmail()
            ? redirect()->intended(route('launch'))->with('success', "You're information has been added successfully")
            : view('customer.auth.verify-email');
    }
}
