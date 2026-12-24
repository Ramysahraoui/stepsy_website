<?php
declare(strict_types=1);

// Usage: php bin/setup.php            import schema.sql and seed.sql into the database from .env
//        php bin/setup.php --no-seed  schema only
//        php bin/setup.php --password reset an admin password interactively

if (PHP_SAPI !== 'cli') {
    exit(1);
}
require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;
use App\Models\User;

ini_set('error_log', '');
ini_set('display_errors', 'stderr');
$fail = static function (string $message): never {
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
};

if (in_array('--password', $argv, true)) {
    $email = trim((string) readline('Admin email: '));
    $user = User::findByEmail($email) ?? $fail("No admin uses $email.");
    $password = (string) readline('New password (10 characters or more): ');
    mb_strlen($password) >= 10 || $fail('Too short, nothing changed.');
    User::setPassword((int) $user['id'], $password);
    exit("Password changed.\n");
}

try {
    $pdo = Database::connection();
} catch (PDOException $e) {
    $fail('Cannot connect to the database: ' . $e->getMessage() . "\nCheck DB_* in .env and that the database exists.");
}
if ($pdo->query('SHOW TABLES')->fetch()) {
    $fail('This database already has tables, so nothing was imported. Use an empty database.');
}
foreach (in_array('--no-seed', $argv, true) ? ['schema'] : ['schema', 'seed'] as $file) {
    // Statements in both files end with ";" at the end of a line.
    foreach (preg_split('/;\s*$/m', file_get_contents(BASE_PATH . "/database/$file.sql")) as $statement) {
        if (trim(preg_replace('/^--.*$/m', '', $statement)) !== '') {
            $pdo->exec($statement);
        }
    }
    echo "Imported $file.sql\n";
}
if ($admin = User::findByEmail('admin@stepsy.local')) {
    // Random for each installation. The dashboard asks for a new one at the first sign-in.
    $password = bin2hex(random_bytes(8));
    User::update((int) $admin['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
    echo "Admin email:        {$admin['email']}\nTemporary password: $password   (shown only now)\n";
}
echo "Done. Sign in at " . full_url('/admin') . "\n";
