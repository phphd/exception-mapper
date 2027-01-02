<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Transcript;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\ExceptionMatchTranscriber;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Qualified\PHP\Message\ExceptionMessageTranscriber;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Throwable;

/**
 * ```diff
 * -   #[Catch_(SomeValueException::class, match: exception_value, format: new Violation(message: new Translate('oops')))]
 * +   #[Catch_(SomeValueException::class, match: exception_value, format: new Transcript(message: new Translate('oops')))]
 * ```
 */

/**
 * @api
 *
 * @implements ExceptionMatchFormatter<Throwable,Translate>
 */
final class Transcript implements ExceptionMatchFormatter
{
    /** @var ExceptionMatchTranscriber<Throwable> */
    private readonly ExceptionMatchTranscriber $transcriber;

    /** @param ExceptionMatchTranscriber<Throwable> $message */
    public function __construct(ExceptionMatchTranscriber $message = new ExceptionMessageTranscriber())
    {
        $this->transcriber = $message;
    }

    public function format(ExceptionMatch $exceptionMatch): Translate
    {
        return $this->transcriber->transcribe($exceptionMatch);
    }
}
