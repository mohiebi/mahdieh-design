<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class PasswordRecoveryController extends Controller
{
    public function requestLink(Request $request): Response
    {
        return Inertia::render('auth/password-recovery', [
            'locale' => $this->locale($request),
            'linkRequested' => $request->session()->get('reset_link_requested', false),
        ]);
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);

        Password::sendResetLink($data);

        return redirect()->route('password.request', ['locale' => $this->locale($request)])
            ->with('reset_link_requested', true);
    }

    public function edit(Request $request, string $token): HttpResponse
    {
        return Inertia::render('auth/password-recovery', [
            'token' => $token,
            'email' => $request->string('email')->toString(),
            'locale' => $this->locale($request),
        ])->toResponse($request)->header('Referrer-Policy', 'no-referrer')->header('Cache-Control', 'no-store');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::reset($data, function (User $user, string $password): void {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['token' => $this->locale($request) === 'de'
                ? 'Dieser Link ist ungültig oder abgelaufen. Fordern Sie einen neuen Link an.'
                : 'This link is invalid or expired. Request a new reset link.']);
        }

        return redirect()->route('login', ['locale' => $this->locale($request)])
            ->with('password_reset', true);
    }

    private function locale(Request $request): string
    {
        return $request->input('locale') === 'de' ? 'de' : 'en';
    }
}
