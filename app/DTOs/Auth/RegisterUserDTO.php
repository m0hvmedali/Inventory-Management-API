<?php

namespace App\DTOs;

use App\Http\Requests\Auth\RegisterRequest;

class RegisterUserData
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $password,
        public readonly string $ipAddress,
        public readonly string $userAgent
    ) {}

    public static function fromRequest(RegisterRequest $request): self
    {
        return new self(
            name: $request->validated('name'),
            email: $request->validated('email'),
            password: $request->validated('password'),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent() ?? 'unknown'
        );
    }
}