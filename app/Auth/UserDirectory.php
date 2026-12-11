<?php

namespace App\Auth;

/**
 * Account storage. The MySQL implementation calls the stored procedures mv_register_user, mv_login_user, mv_get_user.
 */
interface UserDirectory
{
    /** @return array{status: 'OK'|'EMAIL_TAKEN', user_id: ?int} */
    public function register(string $fullName, string $email, ?string $company, string $password): array;

    /** @return array{status: 'OK'|'INVALID', user_id: ?int, full_name: ?string} */
    public function login(string $email, string $password): array;

    /** @return array{full_name: string, email: string, company: ?string, created: string}|null */
    public function find(int $userId): ?array;
}
