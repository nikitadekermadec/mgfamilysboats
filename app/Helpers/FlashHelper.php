<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Core\Session;

class FlashHelper
{
    public static function success(string $message): void
    {
        Session::flash('success', $message);
    }

    public static function error(string $message): void
    {
        Session::flash('error', $message);
    }
}
