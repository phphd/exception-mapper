<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded;

use Closure;
use LogicException;
use PhPhD\ExceptionMapper\ExceptionMatcherNode;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\ConstraintViolationFormatServices;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Symfony\Component\Validator\Validation;
use Throwable;

use function array_map;
use function iterator_to_array;

/**
 * @api
 *
 * @implements ExceptionMatchFormat<ConstraintViolationListInterface,ConstraintViolationFormatServices>
 */
final class ViolationsEmbeddedExceptionFormat implements ExceptionMatchFormat
{
    public function __construct(
        private readonly ViolationsEmbeddedException|ValidationFailedException $exception,
        private readonly ExceptionMatcherNode $node,
    ) {
    }

    /** @param ConstraintViolationFormatServices $services */
    public function __invoke(ExceptionMatchFormatServices $services): ConstraintViolationListInterface
    {
        /** @var list<ConstraintViolationInterface> $violationList */
        $violationList = iterator_to_array($this->exception->getViolations());

        if ([] === $violationList) {
            throw new LogicException('Violation list must not be empty');
        }

        $root = $this->node->getRootObject();
        $propertyPath = $this->node->getPropertyPath()
            ->join('.')
        ;

        if (null !== $services->translate && $this->shouldRedoTranslation($this->exception)) {
            $translateViolation = $this->translateViolation($services->translate);
        } else {
            $translateViolation = null;
        }

        return new ConstraintViolationList(array_map(
            static fn(ConstraintViolationInterface $violation): ConstraintViolation => new ConstraintViolation(
                $translateViolation?->__invoke($violation) ?? $violation->getMessage(),
                $violation->getMessageTemplate(),
                $violation->getParameters(),
                $root,
                $propertyPath,
                $violation->getInvalidValue(),
                $violation->getPlural(),
                $violation->getCode(),
                $violation->getConstraint(),
                $violation->getCause(),
            ),
            $violationList,
        ));
    }

    /**
     * {@see Validation::createCallable()} instantiates a validator afresh
     * w/o the Translator configuration (i.e. locale set from Accept-Language header)
     */
    private function shouldRedoTranslation(Throwable $exception): bool
    {
        if (ValidationFailedException::class !== $exception::class) {
            return false;
        }

        return Validation::class === ($exception->getTrace()[0]['class'] ?? null);
    }

    /**
     * @param Closure(string,?int,array<array-key,mixed>,?string):string $translate
     *
     * @return Closure(ConstraintViolationInterface):string
     */
    private function translateViolation(Closure $translate): Closure
    {
        return static fn(ConstraintViolationInterface $violation): string => $translate(
            $violation->getMessageTemplate(),
            $violation->getPlural(),
            $violation->getParameters(),
            null,
        );
    }
}
