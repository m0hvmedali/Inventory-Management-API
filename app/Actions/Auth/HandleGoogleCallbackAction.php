<?php

namespace App\Actions\Auth;

use App\DTOs\Auth\GoogleCallbackDTO;

class HandleGoogleCallbackAction
{
    /**
     * Handle the data returned from the Google OAuth callback.
     * The action can later be expanded to create or log in the user.
     */
    public function execute(GoogleCallbackDTO $data): array
    {
        return [
            'provider' => $data->provider,
            'email' => $data->email,
            'google_id' => $data->googleId,
            'authenticated' => true,
        ];
    }
}
