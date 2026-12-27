<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoStaticStateOutsideListedPaths\Tests\data;

trait Remembers
{
    /** @var list<int> */
    private static array $held = []; // reported: held
}
