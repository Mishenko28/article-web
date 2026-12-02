<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\Portal\LoginRequest;

class AuthenticationController extends Controller
{
    public function __construct() {}

    public function login()
    {
        $this->data['title_page'] = 'Login';

        return view('portal.auth.login', $this->data);
    }

    public function logout()
    {
        auth('web')->logout();
        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "Logged out successfully. Session closed.");
        return redirect()->route('portal.auth.login');
    }

    public function authenticate(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (!auth('web')->attempt($credentials)) {
            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Invalid credentials. Please try again.");
            return redirect()->back();
        } else {
            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Successfully logged in. Welcome back!");
            return redirect()->route('portal.dashboard.index');
        }
    }
}
