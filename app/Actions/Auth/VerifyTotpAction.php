<?php

namespace App\Actions\Auth;

use App\DTOs\Auth\VerifyTotpDTO;
use App\Services\TotpService;

class VerifyTotpAction
{
    public function __construct(protected TotpService $totpService)
    {
    }

    /**
     * Verify a TOTP code using a dedicated service.
     * This keeps the action focused only on the flow and leaves the algorithm logic in the service.
     */
    public function execute(VerifyTotpDTO $data): bool
    {
        return $this->totpService->verify($data->secret, $data->code);
    }
}
