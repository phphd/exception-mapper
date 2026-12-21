<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Qualified\PHP\Message;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\ExceptionMatchTranscriber;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMatchTranscriber<Throwable>
 */
final class ExceptionMessageTranscriber implements ExceptionMatchTranscriber
{
    public function transcribe(ExceptionMatch $exceptionMatch): Translate
    {
        return new Translate($exceptionMatch->getException()->getMessage());
    }
}
