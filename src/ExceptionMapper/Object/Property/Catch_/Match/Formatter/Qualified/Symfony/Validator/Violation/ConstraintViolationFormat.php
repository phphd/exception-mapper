<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation;

use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\MatchViolationFormatterServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationInterface;

/**
 * @internal
 *
 * @implements ExceptionMatchFormat<ConstraintViolationInterface,MatchViolationFormatterServices>
 */
final class ConstraintViolationFormat implements ExceptionMatchFormat
{
    public function __construct(
        private readonly Translate $transcript,
        private readonly ExceptionMatcherNode $node,
    ) {
    }

    /** @param MatchViolationFormatterServices $services */
    public function __invoke(ExceptionMatchFormatServices $services): ConstraintViolationInterface
    {
        return new ConstraintViolation(
            $this->transcript->translate($services->translate ?? static fn(string $id): string => $id),
            $this->transcript->getId(),
            $this->transcript->getParameters(),
            $this->node->getRootObject(),
            $this->node->getPropertyPath()->join('.'),
            $this->node->getValue(),
            $this->transcript->getCount(),
        );
    }
}
