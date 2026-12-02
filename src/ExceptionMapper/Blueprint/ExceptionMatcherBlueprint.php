<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint;

use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;

/**
 * @internal
 *
 * @template TEmbracingNode of ExceptionMatcherNode
 *
 * @template-covariant TResultingMatcher of ExceptionMatcher
 */
interface ExceptionMatcherBlueprint
{
    /**
     * @param TEmbracingNode $embracingNode
     *
     * @return ?TResultingMatcher
     */
    public function instantiateFor(ExceptionMatcherNode $embracingNode): ?ExceptionMatcher;
}
