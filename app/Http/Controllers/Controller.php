<?php

declare(strict_types=1);

namespace App\Http\Controllers;

abstract class Controller
{
    protected function page(int $max = 100): int
    {
        $page = request()->query('page', 1);

        if (! is_numeric($page)) {
            return 1;
        }

        return min($max, max(1, (int) $page));
    }
}
