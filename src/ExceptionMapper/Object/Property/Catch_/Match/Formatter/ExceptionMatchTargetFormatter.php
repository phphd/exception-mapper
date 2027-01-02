<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatter;
use Throwable;

///** @noinspection PhpIgnoredClassAliasDeclaration */
//if (class_alias(ExceptionMatchFormatter::class, ExceptionMatchTargetFormatter::class)) {
//    return; // Interface is not necessary beyond the static analysis
//}

/**
 * @api
 *
 * TResult-targeted formatter.
 *
 * @template TException of Throwable
 *
 * @template-covariant TResult of mixed
 *
 * @extends ExceptionMatchFormatter<TException,TResult>
 */
interface ExceptionMatchTargetFormatter extends ExceptionMatchFormatter // does it really need to extend?
{
    /**
     * @param ExceptionMatch<covariant TException> $exceptionMatch
     *
     * @return TResult
     */
    public function format(ExceptionMatch $exceptionMatch): mixed;
}
