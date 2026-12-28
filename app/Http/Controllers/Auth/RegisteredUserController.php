<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'countries' => Country::query()->active()->ordered()->get(),
            'defaultCountry' => Country::default(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $countries = Country::query()->active()->get(['id', 'allows_registration']);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:32'],
            'country_id' => ['required', 'integer', Rule::in($countries->pluck('id')->all())],
            'account_type' => ['nullable', Rule::in(['buy', 'sell', 'both'])],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $country = $countries->firstWhere('id', (int) $data['country_id']);

        if ($country === null || ! $country->allows_registration) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['country_id' => 'Registration is not open for that country yet.']);
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'country_id' => $country->id,
            'locale' => app()->getLocale(),
        ] + ['password' => $data['password']]);

        $type = $data['account_type'] ?? 'both';

        $user->forceFill(['account_type' => $type])->save();
        $user->assignRole(match ($type) {
            'buy' => ['buyer'],
            'sell' => ['vendor'],
            default => ['buyer', 'vendor'],
        });

        event(new Registered($user));
        Auth::login($user);
        $request->session()->put('country_code', Country::find($country->id)?->code);

        return redirect()->route('verification.notice')
            ->with('status', 'Welcome. Confirm your email address to unlock buying and selling.');
    }
}
