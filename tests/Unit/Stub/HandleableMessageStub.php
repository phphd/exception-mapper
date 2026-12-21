<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Tests\Unit\Stub;

use ArrayObject;
use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Value\Tests\Stub\SomeValueException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Tests\Stub\MessageContainingException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Tests\Stub\ObjectPropertyMatchedException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Violation;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use PhPhD\ExceptionMapper\Object\Try_;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\AnException;
use PhPhD\ExceptionMapper\Tests\Unit\Stub\Exception\StaticPropertyMatchedException;
use stdClass;
use Symfony\Component\Validator\Exception\ValidationFailedException;

use const PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Symfony\Validator\validated_value;
use const PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\Value\exception_value;
use const PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\embedded_violations;

/**
 * @psalm-suppress InvalidAttribute ("Attribute Catch_ is not repeatable")
 * @psalm-suppress ArgumentTypeCoercion
 */
#[Try_]
final class HandleableMessageStub
{
    #[Catch_(AnException::class, format: new Violation(message: new Translate('oops')))]
    private int $property;

    #[Catch_(ObjectPropertyMatchedException::class, format: new Violation(message: new Translate('oops')))]
    private object $objectProperty;

    #[Catch_(StaticPropertyMatchedException::class, format: new Violation(message: new Translate('oops')))]
    private static string $staticProperty = 'foo';

    private stdClass|NestedHandleableMessage $nestedObject;

    private array $nestedArrayItems; // @phpstan-ignore missingType.iterableValue

    private ArrayObject $nestedIterableItems; // @phpstan-ignore missingType.generics

    #[Catch_(LogicException::class, format: new Violation(message: new Translate('oops')))]
    private string $messageText;

    #[Catch_(SomeValueException::class, match: exception_value, format: new Violation(message: new Translate('oops')))]
    #[Catch_(ValidationFailedException::class, match: validated_value, format: embedded_violations)]
    private string $matchedProperty = 'matched!';

    #[Catch_(MessageContainingException::class)]
    private int $fallBackToExceptionMessage;

    #[Catch_(MessageContainingException::class, format: new Violation(message: new Translate('')))]
    private string $emptyTranslationMessage;

    private function __construct()
    {
    }

    public static function create(): self
    {
        return new self();
    }

    public function withMessageText(string $messageText): self
    {
        $message = clone $this;
        $message->messageText = $messageText;

        return $message;
    }

    public function withObjectProperty(object $objectProperty): self
    {
        $message = clone $this;
        $message->objectProperty = $objectProperty;

        return $message;
    }

    public function withNestedObject(NestedHandleableMessage $nestedObject): self
    {
        $message = clone $this;
        $message->nestedObject = $nestedObject;

        return $message;
    }

    /** @param array<array-key,NestedItem> $items */
    public function withNestedArrayItems(array $items): self
    {
        $message = clone $this;
        $message->nestedArrayItems = $items;

        return $message;
    }

    /** @param ArrayObject<array-key,NestedItem> $items */
    public function withNestedIterableItems(ArrayObject $items): self
    {
        $message = clone $this;
        $message->nestedIterableItems = $items;

        return $message;
    }
}
