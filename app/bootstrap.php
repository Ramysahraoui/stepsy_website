<?php
declare(strict_types=1);

use App\Core\Env;

define('BASE_PATH', dirname(__DIR__));

if (is_file(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
} else {
    // Works without Composer; only MAIL_DRIVER=smtp needs vendor/ (PHPMailer).
    spl_autoload_register(static function (string $class): void {
        if (str_starts_with($class, 'App\\')) {
            $file = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
            if (is_file($file)) {
                require $file;
            }
        }
    });
}

require __DIR__ . '/helpers.php';

Env::load(BASE_PATH . '/.env');

mb_internal_encoding('UTF-8');
date_default_timezone_set(Env::get('APP_TIMEZONE', 'Africa/Algiers'));
error_reporting(E_ALL);
ini_set('display_errors', Env::get('APP_ENV') === 'local' ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/app.log');
