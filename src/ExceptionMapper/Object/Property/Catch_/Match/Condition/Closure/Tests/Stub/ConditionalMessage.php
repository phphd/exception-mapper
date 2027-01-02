<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Closure\Tests\Stub;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Violation;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use PhPhD\ExceptionMapper\Object\Try_;

#[Try_]
final class ConditionalMessage
{
    #[Catch_(ConditionallyCaughtException::class, if: [self::class, 'firstPropertyMatchesException'], format: new Violation(message: new Translate('oops')))]
    private int $firstProperty;

    #[Catch_(ConditionallyCaughtException::class, if: [self::class, 'secondPropertyMatchesException'], format: new Violation(message: new Translate('oops')))]
    private int $secondProperty;

    public static function createWithConditionalProperties(int $firstConditionalProperty, int $secondConditionalProperty): self
    {
        $message = new self();
        $message->firstProperty = $firstConditionalProperty;
        $message->secondProperty = $secondConditionalProperty;

        return $message;
    }

    /** @api */
    public function firstPropertyMatchesException(ConditionallyCaughtException $exception): bool
    {
        return $exception->getConditionValue() === $this->firstProperty;
    }

    /** @api */
    public function secondPropertyMatchesException(ConditionallyCaughtException $exception): bool
    {
        return $exception->getConditionValue() === $this->secondProperty;
    }
}
