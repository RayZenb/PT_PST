<?php

namespace App\Models\Concerns;

use App\Support\IdCipher;

trait HasEncryptedId
{
    public function encryptedId(): string
    {
        return IdCipher::encrypt($this->getKey());
    }
}
