<?php
namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Exceptions\ApiException;

class AuthService
{
    public function login(array $credentials)
    {
        if (!Auth::attempt($credentials)) {
            throw new ApiException("Invalid credentials", 401);
        }
        
        request()->session()->regenerate();
        return Auth::user();
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return true;
    }
}
