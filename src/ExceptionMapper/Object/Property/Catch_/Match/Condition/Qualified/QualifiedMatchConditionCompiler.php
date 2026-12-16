<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionCompiler;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\MatchCondition;
use Psr\Container\ContainerInterface;
use ReflectionProperty;
use Throwable;

/**
 * @internal
 *
 * @template TException of Throwable
 *
 * @implements MatchConditionCompiler<TException>
 */
final class QualifiedMatchConditionCompiler implements MatchConditionCompiler
{
    /**
     * @api
     *
     * @param ContainerInterface<class-string<MatchCondition<covariant TException>>,MatchConditionCompiler<TException>> $matchConditionCompilerRegistry
     */
    public function __construct(
        public readonly ContainerInterface $matchConditionCompilerRegistry,
    ) {
    }

    public function compile(ReflectionProperty $property, Catch_ $catch): ?MatchConditionBlueprint
    {
        $compilerId = $catch->getMatch();

        if (null === $compilerId) {
            return null;
        }

        if (!$this->matchConditionCompilerRegistry->has($compilerId)) {
            throw new LogicException('Match condition compiler not found for: '.$compilerId);
        }

        $matchConditionCompiler = $this->matchConditionCompilerRegistry->get($compilerId);

        return $matchConditionCompiler->compile($property, $catch);
    }
}
