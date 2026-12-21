<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match;

use PhPhD\ExceptionMapper\Object\Property\Catch_\CatchExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\ExceptionMatchTranscriber;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use Throwable;

/**
 * @api
 *
 * @template TException of Throwable
 */
final class ExceptionMatch
{
    public function __construct(
        /** @var TException */
        private readonly Throwable $exception,
        /** @var CatchExceptionMatcherNode<TException> */
        private readonly CatchExceptionMatcherNode $node,
    ) {
    }

    /** @return TException */
    public function getException(): Throwable
    {
        return $this->exception;
    }

    /** @return CatchExceptionMatcherNode<TException> */
    public function getNode(): CatchExceptionMatcherNode
    {
        return $this->node;
    }

    public function format(): mixed
    {
        return $this->node->format($this);
    }
}
