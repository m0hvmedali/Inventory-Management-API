<?php

namespace App\Services;

class DeviceFingerprintService
{
    /**
     * Create a fingerprint from request headers and user agent.
     * This can be used to detect suspicious or repeated logins.
     */
    public function generate(array $headers): string
    {
        $userAgent = $headers['user-agent'] ?? '';
        $ipAddress = $headers['x-forwarded-for'] ?? $headers['remote-addr'] ?? '';

        return hash('sha256', $ipAddress . '|' . $userAgent);
    }
}
