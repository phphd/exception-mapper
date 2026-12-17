<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Object\Tests;

use LogicException;
use PhPhD\ExceptionMapper;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object as _Object;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Object\Tests\Stub\SecretSanta;
use PhPhD\ExceptionMapper\Object\Property\Cascade\Value\Object\Tests\Stub\UnacquaintedPersonException;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\ExceptionMatchList;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/** @internal */
#[CoversClass(_Object\Property\Cascade\Value\Object\Blueprint\CascadeObjectExceptionMatcherBlueprint::class)]
#[CoversClass(_Object\ObjectExceptionMatcherNode::class)]
#[CoversClass(_Object\Property\PropertyExceptionMatcherNode::class)]
final class CascadeObjectExceptionMappingUnitTest extends TestCase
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

    public function testExceptionCanBeCaughtWithinAnObjectCycle(): void
    {
        $matches = $this->mapper->map(new UnacquaintedPersonException('Peter'), self::santaCircle());

        self::assertNotNull($matches);
        self::assertCount(1, $matches);

        [$exceptionMatch] = $matches->toArray();

        /** @var SecretSanta $paul */
        $paul = $exceptionMatch->getNode()->getLeafObject();
        self::assertSame('Paul', $paul->name);
        self::assertSame('giftee.giftee.giftee', $exceptionMatch->getNode()->getPropertyPath()->join('.'));
    }

    #[RunInSeparateProcess]
    public function testObjectCycleIsNotRecursedAgain(): void
    {
        $noMatches = $this->mapper->map(new LogicException(), self::santaCircle());

        self::assertNull($noMatches);
    }

    private static function santaCircle(): SecretSanta
    {
        $peter = new SecretSanta();
        $james = new SecretSanta();
        $paul = new SecretSanta();

        $peter->name = 'Peter';
        $peter->giftee = $james;

        $james->name = 'James';
        $james->giftee = $paul;

        $paul->name = 'Paul';
        $paul->giftee = $peter;

        return $peter;
    }
}
