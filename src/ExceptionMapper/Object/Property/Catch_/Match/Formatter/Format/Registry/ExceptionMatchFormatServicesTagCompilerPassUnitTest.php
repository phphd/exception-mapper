<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\Registry;

use LogicException;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormat;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Format\ExceptionMatchFormatServices;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\ConstraintViolationFormat;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/** @deprecated  */
#[CoversClass(ExceptionMatchFormatServicesTagCompilerPass::class)]
#[CoversClass(ExceptionMatchFormatServiceDefinition::class)]
#[CoversClass(ExceptionMatchFormatServicesServiceDefinition::class)]
#[CoversClass(ExceptionMatchFormatGenericClassName::class)]
final class ExceptionMatchFormatServicesTagCompilerPassUnitTest extends TestCase
{
    public function testServicesAreTaggedWithEachAbstractFormatThatUsesThem(): void
    {
        $container = new ContainerBuilder();
        $services = $container->register('Services');

        foreach (['FirstFormat', 'SecondFormat'] as $formatClass) {
            $container->register($formatClass, $formatClass)
                ->setAbstract(true)
                ->addTag(ExceptionMatchFormat::class)
                ->addTag(ExceptionMatchFormat::class.'<string,Services>')
            ;
        }

        (new ExceptionMatchFormatServicesTagCompilerPass())->process($container);

        self::assertSame([
            ['format' => 'FirstFormat'],
            ['format' => 'SecondFormat'],
        ], $services->getTag(ExceptionMatchFormatServices::class));
    }

    public function testAutoconfiguredFormatDoesNotNeedABaseTag(): void
    {
        $container = (new PhdExceptionMapperExtension())->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__,
        ]);
        $container->register('Services', stdClass::class)->setPublic(true);
        $container->register('Format', ConstraintViolationFormat::class)
            ->setAbstract(true)
            ->setAutoconfigured(true)
            ->addTag(ExceptionMatchFormat::class.'<string,Services>')
        ;

        $container->compile();

        self::assertSame([
            ['format' => ConstraintViolationFormat::class],
        ], $container->getDefinition('Services')->getTag(ExceptionMatchFormatServices::class));
    }

    public function testFormatWithoutQualifiedFormatTagIsRejected(): void
    {
        $container = new ContainerBuilder();
        $container->register('Format')
            ->addTag(ExceptionMatchFormat::class)
        ;

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Format service "Format" does not specify generic arguments. Tag it with ExceptionMatchFormat::class.\'<TResult,TServices>\', specifying your TResult and TServices.');

        (new ExceptionMatchFormatServicesTagCompilerPass())->process($container);
    }

    public function testFormatWithSeveralQualifiedFormatTagsIsRejected(): void
    {
        $container = new ContainerBuilder();
        $container->register('Format')
            ->addTag(ExceptionMatchFormat::class)
            ->addTag(ExceptionMatchFormat::class.'<string,FirstServices>')
            ->addTag(ExceptionMatchFormat::class.'<string,SecondServices>')
        ;

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Format service "Format" must not specify generic arguments more than once.');

        (new ExceptionMatchFormatServicesTagCompilerPass())->process($container);
    }

    public function testMalformedQualifiedFormatTagIsRejected(): void
    {
        $container = new ContainerBuilder();
        $container->register('Format')
            ->addTag(ExceptionMatchFormat::class)
            ->addTag(ExceptionMatchFormat::class.'<string>')
        ;

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Generic type "'.ExceptionMatchFormat::class.'<string>" must match "'.ExceptionMatchFormat::class.'<TResult,TServices>" format.');

        (new ExceptionMatchFormatServicesTagCompilerPass())->process($container);
    }
}
