<?php

namespace App\Auth;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use PDO;
use RuntimeException;

/**
 * Calls the MySQL stored procedures in database/mysql/01_schema.sql.
 * Passwords are encrypted with AES-256 inside MySQL using the key from AUTH_AES_KEY.
 */
class MySqlUserDirectory implements UserDirectory
{
    public function register(string $fullName, string $email, ?string $company, string $password): array
    {
        $row = $this->call('CALL mv_register_user(?, ?, ?, ?, ?)', [$fullName, $email, $company, $password, $this->key()]);

        return [
            'status' => $row?->status === 'OK' ? 'OK' : 'EMAIL_TAKEN',
            'user_id' => $row?->user_id !== null ? (int) $row->user_id : null,
        ];
    }

    public function login(string $email, string $password): array
    {
        $row = $this->call('CALL mv_login_user(?, ?, ?)', [$email, $password, $this->key()]);

        return [
            'status' => $row?->status === 'OK' ? 'OK' : 'INVALID',
            'user_id' => $row?->user_id !== null ? (int) $row->user_id : null,
            'full_name' => $row?->full_name,
        ];
    }

    public function find(int $userId): ?array
    {
        $row = $this->call('CALL mv_get_user(?)', [$userId]);

        return $row ? (array) $row : null;
    }

    /** Runs a CALL and returns its first row, draining extra result sets so the connection stays usable. */
    private function call(string $sql, array $bindings): ?object
    {
        $stmt = $this->db()->getPdo()->prepare($sql);
        $stmt->execute($bindings);
        $row = $stmt->fetch(PDO::FETCH_OBJ) ?: null;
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

    private function key(): string
    {
        $key = (string) config('mvauth.aes_key');

        if (! preg_match('/^[0-9a-fA-F]{64}$/', $key)) {
            throw new RuntimeException('AUTH_AES_KEY must be 64 hex characters (32 bytes) for AES-256.');
        }

        return $key;
    }
}
