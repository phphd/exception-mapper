<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper;

use PhPhD\ExceptionMapper\Matcher\ExceptionMatcher;
use PhPhD\ExceptionMapper\Object\Property\Path\PropertyPath;

/** @api */
interface ExceptionMatcherNode extends ExceptionMatcher
{
    /** @return iterable<ExceptionMatcherNode> */
    public function getTrace(): iterable;

    public function getRootObject(): object;

    public function stemsFrom(object $object): bool;

    public function getLeafObject(): object;

    public function getPropertyPath(): PropertyPath;

    public function getValue(): mixed;
}
