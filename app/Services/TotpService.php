<?php

namespace App\Services;

class TotpService
{
    /**
     * Verify a TOTP code using a simple time-based comparison.
     * This is a placeholder implementation and can be replaced later with a robust library.
     */
    public function verify(string $secret, string $code): bool
    {
        $expected = hash('sha256', $secret . ':' . (int) floor(time() / 30));

        return hash_equals($expected, hash('sha256', $code));
    }
}
