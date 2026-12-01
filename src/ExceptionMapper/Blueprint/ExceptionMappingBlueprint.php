<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Blueprint;

use PhPhD\ExceptionMapper\ExceptionMatcherNode;

/**
 * @internal
 *
 * @template TEmbracingNode of ExceptionMatcherNode
 *
 * @template-covariant TResultingNode of ExceptionMatcherNode
 */
interface ExceptionMappingBlueprint
{
    /**
     * @param TEmbracingNode $embracingNode
     *
     * @return ?TResultingNode
     */
    public function bind(ExceptionMatcherNode $embracingNode): ?ExceptionMatcherNode;
}
