<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class IdCipher
{
    /**
     * Encrypt a numeric primary key into a URL-safe token.
     */
    public static function encrypt(int|string $id): string
    {
        $encrypted = Crypt::encryptString((string) $id);

        return rtrim(strtr($encrypted, '+/', '-_'), '=');
    }

    /**
     * Decrypt a URL-safe token back into a positive integer ID or abort with 404.
     */
    public static function decryptOrFail(string $token): int
    {
        if ($token === '' || ! preg_match('/^[A-Za-z0-9_-]+$/', $token)) {
            abort(404);
        }

        $padded = strtr($token, '-_', '+/');
        $remainder = strlen($padded) % 4;
        if ($remainder !== 0) {
            $padded .= str_repeat('=', 4 - $remainder);
        }

        try {
            $decrypted = Crypt::decryptString($padded);
        } catch (DecryptException) {
            abort(404);
        }

        if (! ctype_digit($decrypted) || (int) $decrypted <= 0) {
            abort(404);
        }

        return (int) $decrypted;
    }

    /**
     * Decrypt the token and find the matching Eloquent model or abort with 404.
     *
     * @template TModel of Model
     * @param  class-string<TModel>  $modelClass
     * @return TModel
     */
    public static function findOrFail(string $modelClass, string $token): Model
    {
        $id = static::decryptOrFail($token);

        return $modelClass::query()->findOrFail($id);
    }
}
