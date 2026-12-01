<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match;

use PhPhD\ExceptionMapper\Object\Property\Catch_\CatchExceptionMatcherNode;
use Throwable;

/**
 * @api
 *
 * @template T of Throwable
 */
final class ExceptionMatch
{
    public function __construct(
        /** @var T */
        private readonly Throwable $exception,
        /** @var CatchExceptionMatcherNode<T> */
        private readonly CatchExceptionMatcherNode $node,
    ) {
    }

    /** @return T */
    public function getException(): Throwable
    {
        return $this->exception;
    }

    /** @return CatchExceptionMatcherNode<T> */
    public function getNode(): CatchExceptionMatcherNode
    {
        return $this->node;
    }
}
