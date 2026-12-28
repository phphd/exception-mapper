<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match;

use Countable;
use Generator;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchNormalizedFormatter;
use Throwable;

use function count;

/** @api */
final class ExceptionMatchList implements Countable
{
    public function __construct(
        /** @var list<ExceptionMatch<Throwable>> */
        private readonly array $exceptionMatches,
    ) {
    }

    /**
     * @template TResult
     *
     * @param ExceptionMatchNormalizedFormatter<Throwable,TResult> $formatter
     *
     * @return Generator<TResult>
     */
    public function format(ExceptionMatchNormalizedFormatter $formatter): Generator
    {
        foreach ($this->exceptionMatches as $match) {
            yield $formatter->format($match);
        }
    }

    /**
     * @internal
     *
     * @return list<ExceptionMatch<Throwable>>
     *
     * @codeCoverageIgnore
     */
    public function toArray(): array
    {
        return $this->exceptionMatches;
    }

    public function count(): int
    {
        return count($this->exceptionMatches);
    }
}
