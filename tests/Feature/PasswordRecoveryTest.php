<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

it('sends a reset link and only accepts it once', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect(route('password.request', ['locale' => 'en']))
        ->assertSessionHas('reset_link_requested', true);

    $token = Notification::sent($user, ResetPassword::class)->sole()->token;
    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();

    $data = [
        'email' => $user->email,
        'token' => $token,
        'password' => 'a-new-password',
        'password_confirmation' => 'a-new-password',
    ];

    $this->post(route('password.update'), $data)
        ->assertRedirect(route('login', ['locale' => 'en']))
        ->assertSessionHas('password_reset', true);

    expect(Hash::check($data['password'], $user->fresh()->password))->toBeTrue();

    $this->post(route('password.update'), $data)->assertSessionHasErrors('token');
});

it('shows the same confirmation for unknown addresses', function () {
    Notification::fake();

    $this->post(route('password.email'), ['email' => 'unknown@example.test'])
        ->assertRedirect(route('password.request', ['locale' => 'en']))
        ->assertSessionHas('reset_link_requested', true);

    Notification::assertNothingSent();
});

it('rejects expired links', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);
    $this->travel(config('auth.passwords.users.expire') + 1)->minutes();

    $this->post(route('password.update'), [
        'email' => $user->email,
        'token' => $token,
        'password' => 'a-new-password',
        'password_confirmation' => 'a-new-password',
    ])->assertSessionHasErrors('token');
});
