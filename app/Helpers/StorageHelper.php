<?php

namespace App\Helpers;

use App\Models\Account;
use App\Models\File;

class StorageHelper
{
    public static function canUploadFile(Account $account): bool
    {
        if ($account->storage_limit_in_mb == 0) {
            return true;
        }

        $vaultIds = $account->vaults()->select('id')->get()->toArray();
        $totalSizeInBytes = File::whereIn('vault_id', $vaultIds)->sum('size');
        $accountLimit = $account->storage_limit_in_mb * 1024 * 1024;

        return $totalSizeInBytes < $accountLimit;
    }

    public static function uploadcare(): array
    {
        // Return empty array — upload now handled by local endpoint
        return [
            'publicKey' => 'local',
            'signature' => null,
            'expire' => null,
        ];
    }
}
