<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;
use App\Services\Totp;

/** People who can open the dashboard: the owner ("admin") and the staff. */
final class User extends Model
{
    protected const TABLE = 'users';

    /** What the owner can open to a member of staff. Settings, staff and the log are never in this list. */
    public const AREAS = [
        'orders' => ['Orders and customers', 'Orders, delivery slips, customers, waiting list, messages'],
        'products' => ['Products and stock', 'Products, sizes, photos, categories'],
        'content' => ['Shop window', 'Collections, banners, journal'],
        'sales' => ['Sales and promo codes', 'Turnover, best sellers, discounts'],
    ];

    /** False until database/upgrade-staff.sql is imported. */
    public static function staffInstalled(): bool
    {
        return Database::has('users', 'areas');
    }

    public static function team(): array
    {
        return Database::all('SELECT * FROM users ORDER BY role, is_active DESC, name');
    }

    public static function findStaff(int $id): ?array
    {
        return Database::first("SELECT * FROM users WHERE id = ? AND role = 'staff'", [$id]);
    }

    /** @return list<string> */
    public static function areas(array $user): array
    {
        return $user['role'] === 'admin' ? array_keys(self::AREAS) : array_values(array_intersect(explode(',', $user['areas'] ?? ''), array_keys(self::AREAS)));
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::first('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public static function setPassword(int $id, string $password): void
    {
        self::update($id, [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'must_change_password' => 0,
        ]);
    }

    /** Replace the password by a random one, to be changed at the next sign-in. Signs the person out everywhere. */
    public static function temporaryPassword(int $id): string
    {
        $password = self::randomPassword();
        self::update($id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT), 'must_change_password' => 1]);
        return $password;
    }

    /** False until database/upgrade-protection.sql is imported. */
    public static function codeInstalled(): bool
    {
        return Database::has('users', 'totp_secret');
    }

    public static function hasCode(array $user): bool
    {
        return ($user['totp_secret'] ?? '') !== '';
    }

    /** The owner can ask everyone to turn on the code before they use the dashboard. */
    public static function mustAddCode(array $user): bool
    {
        return self::codeInstalled() && Setting::get('require_code') === '1' && !self::hasCode($user);
    }

    /** @return list<string> */
    public static function recoveryHashes(array $user): array
    {
        return array_values(array_filter(explode(',', $user['recovery_codes'] ?? '')));
    }

    /** Is this the code of the moment, or a recovery code? Either works once: two people sending the same one cannot both get in. */
    public static function useCode(array $user, string $typed): bool
    {
        $typed = preg_replace('/[^a-z0-9]/', '', strtolower($typed));
        if (preg_match('/^\d{6}$/D', $typed)) {
            $step = Totp::step($user['totp_secret'], $typed);
            return $step && Database::run('UPDATE users SET totp_step = ? WHERE id = ? AND totp_step < ?', [$step, $user['id'], $step])->rowCount() === 1;
        }
        $hashes = self::recoveryHashes($user);
        $used = hash('sha256', $typed);
        if (!in_array($used, $hashes, true)) {
            return false;
        }
        return Database::run(
            'UPDATE users SET recovery_codes = ? WHERE id = ? AND recovery_codes = ?', [implode(',', array_diff($hashes, [$used])), $user['id'], $user['recovery_codes']]
        )->rowCount() === 1;
    }

    /** Eight codes for the day the phone is lost. Only their hashes are kept. @return list<string> */
    public static function newRecoveryCodes(int $id): array
    {
        $codes = array_map(static fn () => self::randomPassword(), range(1, 8));
        self::update($id, ['recovery_codes' => implode(',', array_map(static fn ($code) => hash('sha256', str_replace('-', '', $code)), $codes))]);
        return $codes;
    }

    public static function removeCode(int $id): void
    {
        self::update($id, ['totp_secret' => '', 'totp_step' => 0, 'recovery_codes' => '']);
    }

    public static function randomPassword(): string
    {
        $letters = 'abcdefghjkmnpqrstuvwxyz23456789'; // nothing that looks like something else
        $password = '';
        for ($i = 0; $i < 12; $i++) {
            $password .= ($i && $i % 4 === 0 ? '-' : '') . $letters[random_int(0, strlen($letters) - 1)];
        }
        return $password;
    }

    /** Why this password is too easy to guess, or '' when it is fine. */
    public static function passwordProblem(string $password, string $name, string $email): string
    {
        if (mb_strlen($password) < 10) {
            return t('Use at least 10 characters.');
        }
        if (strlen($password) > 72) {
            return t('Use a shorter password (72 characters at most).');
        }
        $plain = preg_replace('/[^a-z0-9]/', '', strtolower(strtr($password, ['@' => 'a', '$' => 's', '€' => 'e'])));
        $core = strtr(rtrim($plain, '0123456789'), ['0' => 'o', '1' => 'i', '3' => 'e']);
        $known = ['stepsy', 'password', 'motdepasse', 'azerty', 'qwerty', 'admin', 'pyjama', 'algerie', 'bonjour', 'welcome', 'iloveyou', 'jetaime', 'bismillah', 'hamdoullah'];
        foreach ([...preg_split('/[^a-z0-9]+/', strtolower($name)), strtok(strtolower($email), '@')] as $own) {
            if (strlen($own) >= 4) {
                $known[] = preg_replace('/[^a-z0-9]/', '', $own);
            }
        }
        // Take the known words out: what is left is what someone would really have to guess.
        $left = str_replace($known, '', $core);
        $sequence = preg_match('/^(?:0?1234567890*|9876543210*|(.{1,3})\1+)$/', $plain);
        if ($sequence || strlen(count_chars($password, 3)) < 5 || ($left !== $core && strlen($left) < 5)) {
            return t('This password is too easy to guess. Try three or four words that have nothing to do with the shop.');
        }
        return '';
    }
}
