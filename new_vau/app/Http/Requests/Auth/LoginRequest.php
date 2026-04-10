<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ];
    }

    /**
     * Authenticate using username + plain-text password.
     *
     * @throws ValidationException
     */
    public function authenticate(): User|null
    {
        $this->ensureIsNotRateLimited();

        $username = trim($this->string('username')->toString());
        $password = $this->string('password')->toString();

        $user = User::where('username', $username)->first();

        if (! $user) {
            $this->failLogin();
            return null;
        }

        // Plain-text password comparison (no hashing)
        if ($user->password !== $password) {
            $this->failLogin();
            return null;
        }

        // Check if user has at least one valid role via Spatie
        $validRoles = ['Admin', 'ketoan', 'sale', 'ops', 'cs', 'ctv', 'shipper', 'manager'];
        $hasValidRole = $user->hasAnyRole($validRoles);

        if (! $hasValidRole) {
            RateLimiter::hit($this->throttleKey(), 180);

            throw ValidationException::withMessages([
                'username' => 'Tài khoản không có quyền truy cập hệ thống.',
            ]);
        }

        // Check user is active
        if (! $user->isActive()) {
            throw ValidationException::withMessages([
                'username' => 'Tài khoản đã bị vô hiệu hóa.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        return $user;
    }

    protected function failLogin(): void
    {
        RateLimiter::hit($this->throttleKey(), 180);

        throw ValidationException::withMessages([
            'username' => 'Tên đăng nhập hoặc mật khẩu không chính xác.',
        ]);
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('username')).'|'.$this->ip());
    }
}
