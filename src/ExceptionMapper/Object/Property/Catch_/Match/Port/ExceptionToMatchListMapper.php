<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Port;

use PhPhD\ExceptionMapper\ExceptionMapper;
use PhPhD\ExceptionMapper\Object\Blueprint\Registry\ObjectExceptionMatcherBlueprintRegistry;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatchList;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionReciprocal;
use PhPhD\ExceptionToolkit\Unwrapper\ExceptionUnwrapper;
use Throwable;

/**
 * @internal
 *
 * @implements ExceptionMapper<ExceptionMatchList>
 */
final class ExceptionToMatchListMapper implements ExceptionMapper
{
    /** @api */
    public function __construct(
        /** @var ObjectExceptionMatcherBlueprintRegistry<object> */
        private readonly ObjectExceptionMatcherBlueprintRegistry $printRegistry,
        private readonly ExceptionUnwrapper $exceptionUnwrapper,
    ) {
    }

    public function map(Throwable $exception, object $object): ?ExceptionMatchList
    {
        $matcherBlueprint = $this->printRegistry->getMatcherBlueprint($object::class);

        if (null === $matcherBlueprint) {
            return null;
        }

        $matcher = $matcherBlueprint->instantiateFor(object: $object);

        $exceptions = $this->exceptionUnwrapper->unwrap($exception);
        $reciprocal = new ExceptionReciprocal($exceptions);

        if (!$matcher->match($reciprocal)) {
            return null;
        }

        return $reciprocal->getMatches();
    }
}
