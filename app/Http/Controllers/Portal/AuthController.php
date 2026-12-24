<?php

namespace App\Http\Controllers\Portal;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterRequest;
use App\Models\Category;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly RegistrationService $registration) {}

    public function showLogin(Request $request, string $portal): View|RedirectResponse
    {
        $role = UserRole::from($portal);

        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === $role && $user->isActive()) {
                return redirect()->route($portal.'.dashboard');
            }

            $this->clearSession($request);
        }

        return view('portal.auth.login', ['portal' => $portal]);
    }

    public function login(Request $request, string $portal): RedirectResponse
    {
        $role = UserRole::from($portal);
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => ['Invalid credentials.']]);
        }

        $user = Auth::user();
        if ($user->role !== $role || ! $user->isActive()) {
            $this->clearSession($request);

            throw ValidationException::withMessages(['email' => ['This account cannot sign in to this portal.']]);
        }

        $request->session()->regenerate();

        return redirect()->route($portal.'.dashboard');
    }

    public function showRegister(Request $request, string $portal): View|RedirectResponse
    {
        $role = UserRole::from($portal);

        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === $role && $user->isActive()) {
                return redirect()->route($portal.'.dashboard');
            }

            $this->clearSession($request);
        }

        $categories = Category::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('portal.auth.register', ['portal' => $portal, 'categories' => $categories]);
    }

    public function register(RegisterRequest $request, string $portal): RedirectResponse
    {
        $role = UserRole::from($portal);
        $data = array_merge($request->validated(), ['role' => $role->value]);

        $this->registration->register($data);

        Auth::attempt(['email' => $data['email'], 'password' => $data['password']]);
        $request->session()->regenerate();

        return redirect()->route($portal.'.dashboard')
            ->with('status', 'Account created. Please verify your email address.');
    }

    public function logout(Request $request, string $portal): RedirectResponse
    {
        $this->clearSession($request);

        return redirect()->route($portal.'.login')->with('status', 'Signed out.');
    }

    private function clearSession(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
