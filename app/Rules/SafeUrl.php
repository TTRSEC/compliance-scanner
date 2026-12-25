<?php

namespace App\Rules;

use App\Services\Security\UrlSafetyChecker;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * SafeUrl validates URL input against SSRF-sensitive targets.
 */
class SafeUrl implements ValidationRule
{
    private ?string $message = null;

    public function __construct(private readonly UrlSafetyChecker $checker = new UrlSafetyChecker())
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        [$ok, $message] = $this->checker->validate((string) $value);

        if (! $ok) {
            $fail($message ?? 'URL güvenlik kontrolünden geçemedi.');
        }
    }
}
