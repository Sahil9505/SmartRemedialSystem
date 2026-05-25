<?php

namespace App\Http\Requests\Auth;

use App\Services\ActivityLogService;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private ?string $authenticatedGuard = null;

    protected function prepareForValidation(): void
    {
        $this->merge([
            // keep for backward compatibility if routes pass a guard, but not required
            'guard' => $this->input('guard', $this->route('guard', null)),
        ]);
    }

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
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            // guard is optional — authentication will auto-detect role
            'guard' => ['nullable', 'in:web,admin,teacher,student'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): Authenticatable
    {
        $this->ensureIsNotRateLimited();

        foreach ($this->attemptableGuards() as $g) {
            if ($g === 'admin' && ! $this->isAdminIpAllowed()) {
                app(ActivityLogService::class)->record('admin.login.failed', null, [
                    'email' => $this->input('email'),
                    'guard' => $g,
                    'reason' => 'ip_not_allowed',
                ], $this);

                abort(403);
            }

            if (Auth::guard($g)->attempt($this->only('email', 'password'), $this->boolean('remember'))) {
                RateLimiter::clear($this->throttleKey());
                $this->authenticatedGuard = $g;
                return Auth::guard($g)->user();
            }
        }

        RateLimiter::hit($this->throttleKey(), 60);

        app(ActivityLogService::class)->record(
            in_array($this->guardName(), ['admin', 'teacher', 'student'], true) ? $this->guardName() . '.login.failed' : 'auth.login.failed',
            null,
            [
                'email' => $this->input('email'),
                'guard' => $this->guardName(),
            ],
            $this
        );

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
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
            'email' => trans('auth.throttle', [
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
        // Throttle by guard + email + ip to avoid cross-role lockout mixing.
        return Str::transliterate($this->guardName() . '|' . Str::lower($this->string('email')) . '|' . $this->ip());
    }

    public function guardName(): string
    {
        $guard = $this->route('guard') ?: $this->string('guard')->toString() ?: 'web';

        return in_array($guard, ['web', 'admin', 'teacher', 'student'], true) ? $guard : 'web';
    }

    public function authenticatedGuardName(): ?string
    {
        return $this->authenticatedGuard;
    }

    /**
     * Admin credentials are accepted only on the hidden admin login route.
     */
    protected function attemptableGuards(): array
    {
        if ($this->route('guard') === 'admin') {
            return ['admin'];
        }

        $guard = $this->string('guard')->toString();

        if (in_array($guard, ['admin', 'teacher', 'student'], true)) {
            return [$guard];
        }

        return ['admin', 'teacher', 'student'];
    }

    protected function isAdminIpAllowed(): bool
    {
        $allowedIps = config('auth.admin_allowed_ips', []);

        if (empty($allowedIps)) {
            return true;
        }

        return in_array($this->ip(), $allowedIps, true);
    }
}
