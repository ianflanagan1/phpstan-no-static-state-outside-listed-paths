<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoStaticStateOutsideListedPaths;

use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Property;
use PhpParser\Node\Stmt\Static_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports each static property and static variable in a file outside the listed paths. Either
 * keeps a value from one call to the next, so what a call does depends on the calls before it.
 *
 * @implements Rule<Stmt>
 */
final readonly class NoStaticStateOutsideListedPathsRule implements Rule
{
    /**
     * @param string $workingDirectory the directory the patterns start from
     * @param list<string> $paths where static state is allowed, as fnmatch() patterns
     */
    public function __construct(private string $workingDirectory, private array $paths)
    {
    }

    #[Override]
    public function getNodeType(): string
    {
        return Stmt::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $names = match (true) {
            $node instanceof Property && $node->isStatic() => self::propertyNames($node),
            $node instanceof Static_ => self::variableNames($node),
            default => [],
        };

        // PHPStan reads a trait's code as part of each class that uses it, with that class's file
        // as the scope's.
        if ($names === [] || $this->isListed($scope->getTraitReflection()?->getFileName() ?? $scope->getFile())) {
            return [];
        }

        $what = $node instanceof Property ? 'property' : 'variable';

        return array_map(
            static fn (string $name) => RuleErrorBuilder::message(sprintf(
                'The static %s `$%s` keeps its value from one call to the next, so it is global state.',
                $what,
                $name,
            ))
                ->identifier('noStaticStateOutsideListedPaths.' . $what)
                ->tip('Use a constant for a value that never changes. Otherwise keep it in an object, and pass that to the code that needs it.')
                ->build(),
            $names,
        );
    }

    /**
     * @return list<string>
     */
    private static function propertyNames(Property $property): array
    {
        return array_values(array_map(static fn (Node\PropertyItem $item): string => $item->name->toString(), $property->props));
    }

    /**
     * @return list<string>
     */
    private static function variableNames(Static_ $static): array
    {
        return array_values(array_map(
            static fn (Node\StaticVar $item): string => is_string($item->var->name) ? $item->var->name : '',
            $static->vars,
        ));
    }

    private function isListed(string $file): bool
    {
        $directory = rtrim($this->workingDirectory, '/') . '/';

        if (!str_starts_with($file, $directory)) {
            return false;
        }

        $relative = substr($file, strlen($directory));

        foreach ($this->paths as $path) {
            if (fnmatch($path, $relative)) {
                return true;
            }
        }

        return false;
    }
}
