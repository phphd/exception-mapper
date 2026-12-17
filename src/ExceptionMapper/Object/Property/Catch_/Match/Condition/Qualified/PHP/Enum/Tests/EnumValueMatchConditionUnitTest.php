<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests;

use PhPhD\ExceptionMapper;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object\Property;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\ChooseDeliveryMethodCommand;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\Method\DeliveryMethod;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\Priority\DeliveryPriority;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Qualified\PHP\Enum\Tests\Stub\SetDeliveryPriorityCommand;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatchList;
use PhPhD\ExceptionMapper\Tests\Trait\CatchException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use ValueError;

/** @internal */
#[CoversClass(Property\Catch_\Match\Condition\Qualified\PHP\Enum\EnumValueMatchCondition::class)]
#[CoversClass(Property\Catch_\Match\Condition\Qualified\PHP\Enum\EnumValueMatchConditionCompiler::class)]
#[CoversClass(Property\Catch_\Match\Condition\Qualified\PHP\Enum\EnumValueMatchConditionBlueprint::class)]
#[CoversClass(Property\Type\Specification\IntType::class)]
#[CoversClass(Property\Type\Specification\StringType::class)]
#[CoversClass(Property\Catch_\Match\Condition\Composite\CompositeMatchConditionCompiler::class)]
#[CoversClass(Property\Catch_\Match\Condition\Qualified\QualifiedMatchConditionCompiler::class)]
final class EnumValueMatchConditionUnitTest extends TestCase
{
    use CatchException;

    /** @var ExceptionMapper<ExceptionMatchList> */
    private ExceptionMapper $mapper;

    protected function setUp(): void
    {
        parent::setUp();

        $container = (new PhdExceptionMapperExtension())->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
        ]);

        $container->compile();

        /** @var ExceptionMapper<ExceptionMatchList> $mapper */
        $mapper = $container->get(ExceptionMapper::class.'<'.ExceptionMatchList::class.'>');
        $this->mapper = $mapper;
    }

    public function testDoesNotCaptureStringEnumErrorWhenRuleValueIsNull(): void
    {
        $message = new ChooseDeliveryMethodCommand(deliveryMethod: null);
        $originalException = $this->deliveryMethodError('lockr');

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNull($exceptionMatches);
    }

    public function testDoesNotCaptureStringEnumErrorWhenValueDiffers(): void
    {
        $message = new ChooseDeliveryMethodCommand('courier');
        $originalException = $this->deliveryMethodError('courrier');

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNull($exceptionMatches);
    }

    public function testCapturesStringEnumErrorWhenValueIsSame(): void
    {
        $message = new ChooseDeliveryMethodCommand('lockr');
        $originalException = $this->deliveryMethodError('lockr');

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNotNull($exceptionMatches);
    }

    public function testDoesNotCaptureIntEnumErrorWhenRuleValueIsNull(): void
    {
        $message = new SetDeliveryPriorityCommand(priority: null);
        $originalException = $this->deliveryPriorityError(4);

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNull($exceptionMatches);
    }

    public function testDoesNotCaptureIntEnumErrorWhenValueDiffers(): void
    {
        $message = new SetDeliveryPriorityCommand(3);
        $originalException = $this->deliveryPriorityError(4);

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNull($exceptionMatches);
    }

    public function testCapturesIntEnumErrorWhenValueIsSame(): void
    {
        $message = new SetDeliveryPriorityCommand(4);
        $originalException = $this->deliveryPriorityError(4);

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNotNull($exceptionMatches);
    }

    public function testDoesNotCaptureIntEnumErrorWhenValueIsNotIntOrString(): void
    {
        $message = new SetDeliveryPriorityCommand(4.0);
        $originalException = $this->deliveryPriorityError(4);

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNull($exceptionMatches);
    }

    private function deliveryMethodError(string $value): ValueError
    {
        return self::catchException(static fn() => DeliveryMethod::from($value), ValueError::class);
    }

    private function deliveryPriorityError(int $value): ValueError
    {
        return self::catchException(static fn() => DeliveryPriority::from($value), ValueError::class);
    }
}
