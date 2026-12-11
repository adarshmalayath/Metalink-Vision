<?php

namespace App\Auth;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PDO;

/**
 * Calls the MySQL stored procedures in database/mysql/01_schema.sql.
 * Passwords are hashed here with Argon2id; MySQL only ever sees and stores the hash.
 */
class MySqlUserDirectory implements UserDirectory
{
    public function register(string $fullName, string $email, ?string $company, string $password): array
    {
        $row = $this->call('CALL mv_register_user(?, ?, ?, ?)', [$fullName, $email, $company, $this->hash($password)]);

        return [
            'status' => $row?->status === 'OK' ? 'OK' : 'EMAIL_TAKEN',
            'user_id' => $row?->user_id !== null ? (int) $row->user_id : null,
        ];
    }

    public function login(string $email, string $password): array
    {
        $row = $this->call('CALL mv_login_user(?)', [$email]);

        // Check against a dummy hash when the email is unknown, so response time doesn't reveal which emails exist.
        $valid = Hash::driver('argon2id')->check($password, $row->password_hash ?? $this->dummyHash());

        if (! $row || ! $valid) {
            return ['status' => 'INVALID', 'user_id' => null, 'full_name' => null];
        }

        $userId = (int) $row->user_id;

        if (Hash::driver('argon2id')->needsRehash($row->password_hash)) {
            $this->call('CALL mv_update_password_hash(?, ?)', [$userId, $this->hash($password)]);
        }
        $this->call('CALL mv_record_login(?)', [$userId]);

        return ['status' => 'OK', 'user_id' => $userId, 'full_name' => $row->full_name];
    }

    public function find(int $userId): ?array
    {
        $row = $this->call('CALL mv_get_user(?)', [$userId]);

        return $row ? (array) $row : null;
    }

    private function hash(string $password): string
    {
        return Hash::driver('argon2id')->make($password);
    }

    private function dummyHash(): string
    {
        static $hash;

        return $hash ??= $this->hash('not-a-real-password');
    }

    /** Runs a CALL and returns its first row, draining extra result sets so the connection stays usable. */
    private function call(string $sql, array $bindings): ?object
    {
        $stmt = $this->db()->getPdo()->prepare($sql);
        $stmt->execute($bindings);
        $row = $stmt->columnCount() > 0 ? ($stmt->fetch(PDO::FETCH_OBJ) ?: null) : null;
        while ($stmt->nextRowset()) {
            // discard
        }
        $stmt->closeCursor();

        return $row;
    }

    private function db(): Connection
    {
        return DB::connection(config('mvauth.connection'));
    }
}
