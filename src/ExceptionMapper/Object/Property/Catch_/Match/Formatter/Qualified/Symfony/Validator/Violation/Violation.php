<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\ExceptionMatchTranscriber;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Qualified\PHP\Message\ExceptionMessageTranscriber;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Throwable;

/**
 * @api
 *
 * @implements ExceptionMatchFormatFormatter<Throwable,ConstraintViolationInterface>
 */
final class Violation implements ExceptionMatchFormatFormatter
{
    /** @var ExceptionMatchTranscriber<Throwable> */
    private readonly ExceptionMatchTranscriber $transcriber;

    /** @param ExceptionMatchTranscriber<Throwable> $message */
    public function __construct(ExceptionMatchTranscriber $message = new ExceptionMessageTranscriber())
    {
        $this->transcriber = $message;
    }

    public function format(ExceptionMatch $exceptionMatch): ConstraintViolationFormat
    {
        return new ConstraintViolationFormat(
            $this->transcriber->transcribe($exceptionMatch),
            $exceptionMatch->getNode(),
        );
    }
}
