<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Exception;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchResultiveFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Registry\GenericParameterDoesNotTakeTypeException;
use Throwable;

use function sprintf;

/**
 * @internal
 *
 * @template TException of Throwable
 */
final class ExceptionMatchFormatterDoesNotTakeExceptionTypeException extends LogicException
{
    public function __construct(
        /** @var class-string<ExceptionMatchResultiveFormatter<covariant TException,mixed>> */
        public string $formatterId,
        GenericParameterDoesNotTakeTypeException $previous,
    ) {
        parent::__construct(
            sprintf('Exception Match Formatter "%s" does not take the exception type.', $this->formatterId),
            previous: $previous,
        );
    }
}
