<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\TraceOrigin\Tests;

use InvalidArgumentException;
use PhPhD\ExceptionMapper;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object as _Object;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\TraceOrigin\Tests\Stub\Email;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\TraceOrigin\Tests\Stub\Hook\HookOriginConditionMessage;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\TraceOrigin\Tests\Stub\Hook\ProductHookedEntity;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\TraceOrigin\Tests\Stub\OriginConditionMessage;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatchList;
use PhPhD\ExceptionMapper\Tests\Trait\CatchException;
use PhPhD\ExceptionMapper\Util;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Exception\ValidationFailedException;

use function PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Condition\TraceOrigin\Tests\Stub\validate_email_string;

/** @internal */
#[CoversClass(Util\Iterator\MemoizingIteratorAggregate::class)]
#[CoversClass(Util\Iterator\IsEmptyIterable::class)]
#[CoversClass(_Object\Property\Catch_::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\TraceOrigin\ExceptionTraceOriginMatchCondition::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\TraceOrigin\ExceptionTraceOriginMatchConditionCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Blueprint\PreCompiledMatchConditionBlueprint::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Composite\CompositeMatchConditionCompiler::class)]
#[CoversClass(_Object\Property\Catch_\Match\Condition\Composite\CompositeMatchConditionBlueprint::class)]
final class ExceptionTraceOriginMatchConditionUnitTest extends TestCase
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

    public function testMatchExceptionByOriginClass(): void
    {
        $message = new OriginConditionMessage(email: 'non-email');

        $emailValidationException = self::catchException(
            static fn(): string => Email::fromString('non-email')->getEmail(),
            ValidationFailedException::class,
        );

        $exceptionMatches = $this->mapper->map($emailValidationException, $message);

        self::assertNotNull($exceptionMatches);
        self::assertCount(1, $exceptionMatches);

        [$exceptionMatch] = $exceptionMatches->toArray();

        self::assertSame('email', $exceptionMatch->getNode()->getPropertyPath()->join('.'));
    }

    public function testMatchExceptionByOriginClassMethod(): void
    {
        $message = new OriginConditionMessage(uid: 'invalid-uuid');

        $uidValidationException = self::catchException(
            static fn(): Uuid => Uuid::fromString('invalid-uuid'),
            InvalidArgumentException::class,
        );

        $exceptionMatches = $this->mapper->map($uidValidationException, $message);

        self::assertNotNull($exceptionMatches);
        self::assertCount(1, $exceptionMatches);

        [$exceptionMatch] = $exceptionMatches->toArray();

        self::assertSame('uid', $exceptionMatch->getNode()->getPropertyPath()->join('.'));
    }

    public function testMatchExceptionByCallableStringOrigin(): void
    {
        $message = new OriginConditionMessage(anotherEmail: 'non-email');

        $originValidationException = self::catchException(
            static fn() => validate_email_string('non-email'),
            ValidationFailedException::class,
        );

        $exceptionMatches = $this->mapper->map($originValidationException, $message);

        self::assertNotNull($exceptionMatches);
        self::assertCount(1, $exceptionMatches);

        [$exceptionMatch] = $exceptionMatches->toArray();

        self::assertSame('anotherEmail', $exceptionMatch->getNode()->getPropertyPath()->join('.'));
    }

    public function testMatchExceptionByOriginPropertyHook(): void
    {
        if (\PHP_VERSION_ID < 80400) {
            self::markTestSkipped('Property hooks require PHP 8.4.');
        }

        $entity = new ProductHookedEntity();
        $message = new HookOriginConditionMessage('');

        $titleValidationException = self::catchException(
            static fn() => $entity->setTitle(''),
            ValidationFailedException::class,
        );

        $exceptionMatches = $this->mapper->map($titleValidationException, $message);

        self::assertNotNull($exceptionMatches);
        self::assertCount(1, $exceptionMatches);

        [$exceptionMatch] = $exceptionMatches->toArray();

        self::assertSame('title', $exceptionMatch->getNode()->getPropertyPath()->join('.'));
    }

    public function testDoesNotMatchExceptionThrownFromAnotherPropertyHook(): void
    {
        if (\PHP_VERSION_ID < 80400) {
            self::markTestSkipped('Property hooks require PHP 8.4.');
        }

        $entity = new ProductHookedEntity();
        $message = new HookOriginConditionMessage('invalid email');

        $entity->setTitle('invalid email');

        $emailValidationException = self::catchException(
            $entity->getEmailTitle(...),
            ValidationFailedException::class,
        );

        $exceptionMatches = $this->mapper->map($emailValidationException, $message);

        self::assertNull($exceptionMatches);
    }
}
