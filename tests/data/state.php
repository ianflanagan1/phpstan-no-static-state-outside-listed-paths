<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoStaticStateOutsideListedPaths\Tests\data;

final class Counter
{
    public const int LIMIT = 3;

    public static int $total = 0; // reported: total

    private static int $low = 0, $high = 1; // reported: low, high

    private int $own = 0;

    public static function next(): int
    {
        static $calls = 0; // reported: calls

        return self::$total + self::$low + self::$high + ++$calls;
    }

    public function own(): int
    {
        return ++$this->own;
    }
}

function counted(): int
{
    static $a = 1, $b = 2; // reported: a, b

    $double = static fn (int $number): int => $number * 2;

    return $double($a + $b);
}
