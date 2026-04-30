<?php

declare(strict_types=1);

use App\Core\App;
use App\Core\Router;
use App\Core\Session;

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

if (!defined('VIEW_PATH')) {
    define('VIEW_PATH', BASE_PATH . '/app/Views');
}

require_once BASE_PATH . '/bootstrap/helpers.php';
load_env(BASE_PATH . '/.env');

require_once BASE_PATH . '/bootstrap/autoload.php';

if (is_file(BASE_PATH . '/vendor/autoload.php')) {
    require_once BASE_PATH . '/vendor/autoload.php';
}

date_default_timezone_set((string) env('APP_TIMEZONE', 'America/Guadeloupe'));
Session::start((string) env('SESSION_NAME', 'mg_family_boats_session'));

$router = new Router();

require BASE_PATH . '/routes/web.php';
require BASE_PATH . '/routes/admin.php';

return new App($router);
