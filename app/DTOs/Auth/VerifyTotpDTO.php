<?php

namespace App\DTOs\Auth;

class VerifyTotpDTO
{
    public function __construct(
        public string $secret,
        public string $code
    ) {
    }

    /**
     * Build the DTO from request input.
     * This keeps validation and transformation logic simple and reusable.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            secret: $data['secret'] ?? '',
            code: $data['code'] ?? ''
        );
    }
}
