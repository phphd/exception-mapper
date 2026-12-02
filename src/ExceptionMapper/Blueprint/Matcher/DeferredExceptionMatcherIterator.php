<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint\Matcher;

use Iterator;
use IteratorAggregate;
use PhPhD\ExceptionMapper\Blueprint\ExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use Webmozart\Assert\Assert;

/**
 * @internal
 *
 * @template TEmbracingNode of ExceptionMatcherNode
 *
 * @implements IteratorAggregate<int,ExceptionMatcher>
 */
final class DeferredExceptionMatcherIterator implements IteratorAggregate
{
    /** @var ?TEmbracingNode */
    private ?ExceptionMatcherNode $embracingNode = null;

    public function __construct(
        /** @var iterable<ExceptionMatcherBlueprint<TEmbracingNode,ExceptionMatcher>> */
        private readonly iterable $prints,
    ) {
    }

    /** @param TEmbracingNode $embracingNode */
    public function bindNode(ExceptionMatcherNode $embracingNode): void
    {
        Assert::null($this->embracingNode);

        $this->embracingNode = $embracingNode;
    }

    /** @return Iterator<int,ExceptionMatcher> */
    public function getIterator(): Iterator
    {
        Assert::notNull($this->embracingNode);

        foreach ($this->prints as $print) {
            if (null !== $matcher = $print->instantiateFor($this->embracingNode)) {
                yield $matcher;
            }
        }
    }
}
