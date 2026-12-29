<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Support\SizanSifreler;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'login' => ['sometimes', 'string'],
            'email' => ['sometimes', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $loginInput = trim($this->input('login') ?? $this->input('email') ?? '');
        $password = $this->input('password');

        if (empty($loginInput)) {
            throw ValidationException::withMessages([
                'login' => 'Lütfen telefon numaranızı veya e-posta adresinizi giriniz.',
            ]);
        }

        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL);
        $authenticated = false;

        if ($isEmail) {
            $authenticated = $this->girisDene(['email' => $loginInput, 'password' => $password]);
        } else {
            // Cep telefonu ile giriş
            $cleanPhone = preg_replace('/[^0-9]/', '', $loginInput);
            if (str_starts_with($cleanPhone, '90') && strlen($cleanPhone) === 12) {
                $cleanPhone = '0' . substr($cleanPhone, 2);
            } elseif (!str_starts_with($cleanPhone, '0') && strlen($cleanPhone) === 10) {
                $cleanPhone = '0' . $cleanPhone;
            }

            // 1. Doğrudan phone kolonu ile dene
            $authenticated = $this->girisDene(['phone' => $cleanPhone, 'password' => $password]);

            // 2. Olmazsa fallback email ile dene
            if (!$authenticated) {
                $fallbackEmail = $cleanPhone . '@musteri.istanbulcicekevi.com';
                $authenticated = $this->girisDene(['email' => $fallbackEmail, 'password' => $password]);
            }
            if (!$authenticated) {
                $fallbackEmailOld = $cleanPhone . '@musteri.istanbulsuaritmamarketi.com';
                $authenticated = $this->girisDene(['email' => $fallbackEmailOld, 'password' => $password]);
            }
        }

        if (! $authenticated) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'login' => 'Telefon numarası / e-posta veya şifre hatalı.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /** Girişi dener; internete sızmış bir şifre doğru olsa bile yönetim hesabını açmaz. */
    private function girisDene(array $bilgiler): bool
    {
        return Auth::attemptWhen($bilgiler, function (User $user): bool {
            if ($user->role !== 'customer' && SizanSifreler::iceriyor((string) $this->input('password'))) {
                throw ValidationException::withMessages(['login' => SizanSifreler::UYARI]);
            }

            return true;
        }, $this->boolean('remember'));
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        $giris = Str::lower(trim((string) ($this->input('login') ?? $this->input('email') ?? '')));

        // Telefon hangi biçimde yazılırsa yazılsın aynı deneme sayacına düşer.
        if (! str_contains($giris, '@')) {
            $giris = substr(preg_replace('/\D/', '', $giris) ?? '', -10);
        }

        return Str::transliterate($giris.'|'.$this->ip());
    }
}
