<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Matcher\Composite;

use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionReciprocal;

/** @internal */
final class CompositeExceptionMatcher implements ExceptionMatcher
{
    public function __construct(
        /** @var iterable<ExceptionMatcher> */
        private readonly iterable $matchers,
    ) {
    }

    public function match(ExceptionReciprocal $reciprocal): bool
    {
        foreach ($this->matchers as $matcher) {
            if ($matcher->match($reciprocal)) {
                return true;
            }
        }

        return false;
    }
}
