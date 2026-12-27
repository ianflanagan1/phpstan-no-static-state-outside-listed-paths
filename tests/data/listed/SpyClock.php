<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoStaticStateOutsideListedPaths\Tests\data;

final class SpyClock
{
    use Remembers;

    public static int $reads = 0;

    public static function read(): int
    {
        static $time = 0;

        return $time += ++self::$reads + count(self::$held);
    }
}
