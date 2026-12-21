<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use Throwable;

/**
 * @api
 *
 * @template TException of Throwable
 */
interface ExceptionMatchTranscriber
{
    /** @param ExceptionMatch<covariant TException> $exceptionMatch */
    public function transcribe(ExceptionMatch $exceptionMatch): Translate;
}
