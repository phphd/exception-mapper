<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Iterable\Blueprint;

use Generator;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Blueprint\Matcher\LateBindingExceptionMatcherIteratorAggregate;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\Composite\CompositeExceptionMatcher;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Property\Type\Specification\MixedIterableType;

use function is_int;
use function is_string;

/**
 * @internal
 *
 * @implements ExceptionMatcherBlueprint<ExceptionMatcherNode,CompositeExceptionMatcher>
 */
final class CascadeIterableExceptionMatcherBlueprint implements ExceptionMatcherBlueprint
{
    public function __construct(
        /** @var ExceptionMatcherBlueprint<ExceptionMatcherNode,ExceptionMatcher> */
        private readonly ExceptionMatcherBlueprint $cascadeMatcherPrint,
    ) {
    }

    public function bind(ExceptionMatcherNode $embracingNode): ?CompositeExceptionMatcher
    {
        $value = $embracingNode->getValue();

        if ([] === $value || !self::isIterable()($value)) {
            return null;
        }

        $itemMatchers = new LateBindingExceptionMatcherIteratorAggregate($this->iterableItemBlueprints($value));

        $itemMatchers->attachNode($embracingNode);

        return new CompositeExceptionMatcher($itemMatchers);
    }

    /**
     * @param iterable<mixed,mixed> $iterable
     *
     * @return Generator<int,ItemOfIterableExceptionMatcherBlueprint>
     */
    private function iterableItemBlueprints(iterable $iterable): Generator
    {
        foreach ($iterable as $key => $item) {
            if (!is_int($key) && !is_string($key)) {
                continue;
            }

            yield new ItemOfIterableExceptionMatcherBlueprint($this->cascadeMatcherPrint, $key, $item);
        }
    }

    /** Iterable might contain #[Try_]-attributed objects */
    public static function isIterable(): MixedIterableType
    {
        static $isIterable = new MixedIterableType();

        /** @phpstan-var MixedIterableType */
        return $isIterable;
    }
}
