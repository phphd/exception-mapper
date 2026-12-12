<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Linter\Tests\Stub;

use PhPhD\ExceptionMapper\Object\Blueprint\ObjectExceptionMatcherBlueprint;
use PhPhD\ExceptionMapper\Object\Try_;

/**
 * Declares #[Try_] yet has neither #[Catch_] mappings nor any property whose type could hold a
 * matchable object, so the compiler produces no {@see ObjectExceptionMatcherBlueprint} and the class can never match.
 */
#[Try_]
final class TryPresentCatchAbsentMessage
{
    private int $value = 0;

    private TryAbsentFinalMessage $nested;

    // Doesn't count for nested matching since no other non-self matchable property exists
    private ?self $next = null;
}
