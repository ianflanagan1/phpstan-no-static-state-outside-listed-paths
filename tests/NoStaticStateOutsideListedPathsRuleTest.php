<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoStaticStateOutsideListedPaths\Tests;

use IanFlanagan\PhpstanRules\NoStaticStateOutsideListedPaths\NoStaticStateOutsideListedPathsRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoStaticStateOutsideListedPathsRule>
 */
final class NoStaticStateOutsideListedPathsRuleTest extends RuleTestCase
{
    public function test_each_static_property_and_static_variable_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/state.php'], [
            self::isState('property', 'total', 11),
            self::isState('property', 'low', 13),
            self::isState('property', 'high', 13),
            self::isState('variable', 'calls', 19),
            self::isState('variable', 'a', 32),
            self::isState('variable', 'b', 32),
        ]);
    }

    public function test_static_state_in_a_listed_path_is_allowed_but_not_that_of_a_trait_outside_it(): void
    {
        $this->analyse([__DIR__ . '/data/listed/SpyClock.php', __DIR__ . '/data/Remembers.php'], [
            self::isState('property', 'held', 10),
        ]);
    }

    /**
     * @return array{string, int, string}
     */
    private static function isState(string $what, string $name, int $line): array
    {
        return [
            "The static {$what} `\${$name}` keeps its value from one call to the next, so it is global state.",
            $line,
            'Use a constant for a value that never changes. Otherwise keep it in an object, and pass that to the code that needs it.',
        ];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return new NoStaticStateOutsideListedPathsRule(__DIR__, ['data/listed/*']);
    }
}
