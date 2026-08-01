<?php
// this action is responsible for preparing the user data for registration.

// It receives a DTO instead of raw request data, which makes the logic cleaner and easier to test.

// Its main role is to prepare the payload that will later be used to create a user model.

namespace App\Actions\Auth;

use App\DTOs\RegisterUserData;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class RegisterUserAction
{
    public function execute(RegisterUserData $data): array
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data->name,
                'email' => $data->email,
                'password' => Hash::make($data->password),
            ]);

            $user->assignRole('user');

            event(new Registered($user));

            $fingerprint = hash('sha256', $data->ipAddress . $data->userAgent);

            $tokenResult = $user->createToken('auth_token', [
                'device_fingerprint' => $fingerprint
            ]);

            AuditLog::create([
                'user_id' => $user->id,
                'event' => 'user_registered',
                'ip_address' => $data->ipAddress,
                'user_agent' => $data->userAgent,
            ]);

            return [
                'user' => $user,
                'token' => $tokenResult->plainTextToken,
            ];
        });
    }
}