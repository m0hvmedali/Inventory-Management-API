<?php

namespace App\DTOs\Auth;

class GoogleCallbackDTO
{
    public function __construct(
        public string $provider,
        public string $email,
        public string $googleId
    ) {
    }

    /**
     * Create the DTO from callback payload data.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            provider: $data['provider'] ?? 'google',
            email: $data['email'] ?? '',
            googleId: $data['google_id'] ?? ''
        );
    }
}
