<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Composite;

use Iterator;
use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionBlueprint;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Blueprint\MatchConditionCompiler;
use PhPhD\ExceptionMapper\Util\Iterator\IsEmptyIterable;
use PhPhD\ExceptionMapper\Util\Iterator\MemoizingIteratorAggregate;
use ReflectionProperty;
use Throwable;

use function is_array;
use function iterator_to_array;

/**
 * @internal
 *
 * @template T of Throwable
 *
 * @implements MatchConditionCompiler<T>
 */
final class CompositeMatchConditionCompiler implements MatchConditionCompiler
{
    /** @api */
    public function __construct(
        /** @var iterable<MatchConditionCompiler<T>> */
        public readonly iterable $compilers,
    ) {
    }

    /**
     * @param Catch_<T,T> $catch
     *
     * @return ?CompositeMatchConditionBlueprint<T>
     */
    public function compile(ReflectionProperty $property, Catch_ $catch): ?CompositeMatchConditionBlueprint
    {
        $print = new CompositeMatchConditionBlueprint(new MemoizingIteratorAggregate($this->conditionPrints($property, $catch)));

        if ((new IsEmptyIterable($print->prints))()) {
            return null;
        }

        return $print;
    }

    /**
     * @template TException of Throwable
     *
     * @param CompositeMatchConditionBlueprint<TException> $print
     *
     * @return CompositeMatchConditionBlueprint<TException>
     */
    public static function materialize(CompositeMatchConditionBlueprint $print): CompositeMatchConditionBlueprint
    {
        if (is_array($print->prints)) {
            return $print;
        }

        $prints = iterator_to_array(self::unwrapPrints($print), preserve_keys: false);

        if ([] === $prints) {
            throw new LogicException('#[Catch_] condition is compiled to an empty condition, so it would\'ve matched any exception');
        }

        return new CompositeMatchConditionBlueprint($prints);
    }

    /**
     * @template TException of Throwable
     *
     * @param CompositeMatchConditionBlueprint<TException> $print
     *
     * @return Iterator<MatchConditionBlueprint<TException>>
     */
    private static function unwrapPrints(CompositeMatchConditionBlueprint $print): Iterator
    {
        foreach ($print->prints as $nestedPrint) {
            if ($nestedPrint instanceof CompositeMatchConditionBlueprint) {
                /** @var CompositeMatchConditionBlueprint<TException> $nestedPrint */
                yield from self::unwrapPrints($nestedPrint);
            } else {
                yield $nestedPrint;
            }
        }
    }

    /**
     * @param Catch_<T,T> $catch
     *
     * @return Iterator<MatchConditionBlueprint<T>>
     */
    private function conditionPrints(ReflectionProperty $property, Catch_ $catch): Iterator
    {
        foreach ($this->compilers as $compiler) {
            if (null !== $print = $compiler->compile($property, $catch)) {
                yield $print;
            }
        }
    }
}
