<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Tests\Stub\Cart;

use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatch;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchTargetFormatter;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\ConstraintViolationFormatServices;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationInterface;

use function strtr;

const out_of_stock = OutOfStockExceptionMatchFormatter::class;

/** @implements ExceptionMatchTargetFormatter<OutOfStockProductException,ConstraintViolationInterface> */
final class OutOfStockExceptionMatchFormatter implements ExceptionMatchTargetFormatter
{
    /** @api */
    public function __construct(
        private readonly ConstraintViolationFormatServices $services,
    ) {
    }

    /** @param ExceptionMatch<covariant OutOfStockProductException> $exceptionMatch */
    public function format(ExceptionMatch $exceptionMatch): ConstraintViolationInterface
    {
        $exception = $exceptionMatch->getException();
        $node = $exceptionMatch->getNode();

        /** @var AddProductToCartCommand $command */
        $command = $node->getLeafObject();

        $shortage = $command->quantity - $exception->getAvailableQuantity();

        $parameters = [
            '{{ available }}' => (string)$exception->getAvailableQuantity(),
            '{{ shortage }}' => (string)$shortage,
        ];

        $messageTemplate = 1 === $shortage
            ? 'Only {{ available }} left in stock. Reduce the quantity by {{ shortage }} item.'
            : 'Only {{ available }} left in stock. Reduce the quantity by {{ shortage }} items.';

        return new ConstraintViolation(
            $this->services->translate?->__invoke($messageTemplate, $shortage, $parameters, null)
                ?? strtr($messageTemplate, $parameters),
            $messageTemplate,
            $parameters,
            $node->getRootObject(),
            $node->getPropertyPath()->join('.'),
            $node->getValue(),
            $shortage,
        );
    }
}
