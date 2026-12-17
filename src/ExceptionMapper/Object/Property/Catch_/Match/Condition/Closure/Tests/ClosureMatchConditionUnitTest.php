<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Closure\Tests;

use PhPhD\ExceptionMapper;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Closure\Tests\Stub\ConditionallyCaughtException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Closure\Tests\Stub\ConditionalMessage;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\Closure\Tests\Stub\ConditionalMessageHolder;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatchList;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/** @internal */
#[CoversClass(Condition\Closure\ClosureMatchCondition::class)]
#[CoversClass(Condition\Closure\SimpleIfClosureMatchConditionCompiler::class)]
#[CoversClass(Condition\Closure\SimpleIfClosureMatchConditionBlueprint::class)]
#[CoversClass(Condition\Composite\CompositeMatchConditionCompiler::class)]
final class ClosureMatchConditionUnitTest extends TestCase
{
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

    public function testDoesntCaptureConditionalExceptionWhenConditionIsNotMet(): void
    {
        $message = new ConditionalMessageHolder(ConditionalMessage::createWithConditionalProperties(11, 41));
        $originalException = new ConditionallyCaughtException(12);

        $violationList = $this->mapper->map($originalException, $message);

        self::assertNull($violationList);
    }

    public function testCaptureConditionalException(): void
    {
        $message = new ConditionalMessageHolder(ConditionalMessage::createWithConditionalProperties(11, 41));
        $originalException = new ConditionallyCaughtException(41);

        $exceptionMatches = $this->mapper->map($originalException, $message);

        self::assertNotNull($exceptionMatches);
        self::assertCount(1, $exceptionMatches);

        [$exceptionMatch] = $exceptionMatches->toArray();

        self::assertSame('conditionalMessage.secondProperty', $exceptionMatch->getNode()->getPropertyPath()->join('.'));
        self::assertSame(41, $exceptionMatch->getNode()->getValue());
    }
}
