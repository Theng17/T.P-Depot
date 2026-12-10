<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    const MAX_ATTEMPTS = 5;

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);

        $remember = $request->boolean('remember');
        $existingUser = User::where('email', $credentials['email'])->first();

        if ($existingUser && $existingUser->isLocked()) {
            return back()->withErrors([
                'email' => $existingUser->isAdmin()
                    ? 'គណនីនេះត្រូវបានចាក់សោ ដោយសារព្យាយាមចូលខុសច្រើនដង។ សូមប្រើ "ភ្លេចលេខសម្ងាត់?" ដើម្បីកំណត់លេខសម្ងាត់ថ្មី។'
                    : 'គណនីនេះត្រូវបានចាក់សោ ដោយសារព្យាយាមចូលខុសច្រើនដង។ សូមទាក់ទង Admin ដើម្បីដោះសោ។',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'គណនីនេះត្រូវបានបិទ។ សូមទាក់ទង Admin។']);
            }

            $user->update(['last_login_at' => now(), 'failed_login_attempts' => 0]);

            // System ពិនិត្យ role → redirect
            return $this->redirectByRole($user->role);
        }

        if ($existingUser) {
            $existingUser->increment('failed_login_attempts');

            if ($existingUser->failed_login_attempts >= self::MAX_ATTEMPTS) {
                $existingUser->update(['locked_at' => now()]);

                return back()->withErrors([
                    'email' => $existingUser->isAdmin()
                        ? 'អ្នកបានវាយខុសច្រើនដងពេក — គណនីត្រូវបានចាក់សោ។ សូមប្រើ "ភ្លេចលេខសម្ងាត់?" ដើម្បីកំណត់លេខសម្ងាត់ថ្មី។'
                        : 'អ្នកបានវាយខុសច្រើនដងពេក — គណនីត្រូវបានចាក់សោ។ សូមទាក់ទង Admin ដើម្បីដោះសោ។',
                ])->onlyInput('email');
            }

            $remaining = self::MAX_ATTEMPTS - $existingUser->failed_login_attempts;

            return back()->withErrors([
                'email' => "អ៊ីមែល ឬលេខសម្ងាត់មិនត្រឹមត្រូវ។ (នៅសល់ {$remaining} ដងទៀត មុនគណនីនឹងចាក់សោ)",
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'អ៊ីមែល ឬលេខសម្ងាត់មិនត្រឹមត្រូវ។',
        ])->onlyInput('email');
    }

    protected function redirectByRole(string $role)
    {
        return match ($role) {
            'admin'        => redirect()->route('dashboard'),
            'stock_keeper' => redirect()->route('dashboard'),
            'seller'       => redirect()->route('dashboard'),
            default        => redirect()->route('dashboard'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
} 
