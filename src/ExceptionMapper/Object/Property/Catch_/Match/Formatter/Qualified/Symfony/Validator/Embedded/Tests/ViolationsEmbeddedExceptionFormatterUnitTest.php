<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\Tests;

use Composer\InstalledVersions;
use LogicException;
use PhPhD\ExceptionMapper;
use PhPhD\ExceptionMapper\Connector\Symfony\PhdExceptionMapperExtension;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\Tests\Stub\MessageWithEmbeddedViolations;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\Tests\Stub\NestedMessageWithEmbeddedViolations;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\Tests\Stub\ViolationsEmbeddedExampleException;
use PhPhD\ExceptionMapper\Tests\Trait\CatchException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\ConstraintViolationListInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Symfony\Component\Validator\Validation;
use Symfony\Contracts\Translation\TranslatorInterface;
use Throwable;

use function sprintf;
use function strtr;
use function version_compare;

/** @internal */
#[CoversClass(Catch_\Match\Port\Symfony\Validator\ExceptionToViolationListMapper::class)]
#[CoversClass(Catch_\Match\Formatter\Format\Adapter\ExceptionMatchTargetFormatterAdapter::class)]
#[CoversClass(Catch_\Match\Formatter\Defaulting\DefaultingExceptionMatchFormatter::class)]
#[CoversClass(Catch_\Match\Formatter\PortedExceptionMatchFormatter::class)]
#[CoversClass(Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\ViolationsEmbeddedExceptionFormatter::class)]
#[CoversClass(Catch_\Match\Formatter\Qualified\Symfony\Validator\Embedded\ViolationsEmbeddedExceptionFormat::class)]
#[CoversClass(Catch_\Match\Formatter\Translator\SymfonyTranslator::class)]
final class ViolationsEmbeddedExceptionFormatterUnitTest extends TestCase
{
    use CatchException;

    /** @var ExceptionMapper<ConstraintViolationListInterface> */
    private ExceptionMapper $mapper;

    protected function setUp(): void
    {
        parent::setUp();

        $container = (new PhdExceptionMapperExtension())->getContainer([
            'kernel.environment' => 'test',
            'kernel.build_dir' => __DIR__.'/var',
        ]);

        $translator = $this->createMock(TranslatorInterface::class);
        $translator->method('trans')
            ->willReturnCallback(static fn(
                string $id,
                array $params,
                string $domain,
            ): string => sprintf('re-translated [%s]: %s ', $domain, strtr($id, $params)))
        ;
        $container->set('translator', $translator);
        $container->setParameter('validator.translation_domain', 'domain');

        $container->compile();

        /** @var ExceptionMapper<ConstraintViolationListInterface> $mapper */
        $mapper = $container->get(ExceptionMapper::class.'<'.ConstraintViolationListInterface::class.'>');
        $this->mapper = $mapper;
    }

    public function testEmptyEmbeddedViolationListFails(): void
    {
        $message = MessageWithEmbeddedViolations::create()->withNestedObject(new NestedMessageWithEmbeddedViolations());

        $originalException = new ViolationsEmbeddedExampleException(new ConstraintViolationList());

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Violation list must not be empty');

        $this->mapper->map($originalException, $message);
    }

    public function testViolationsFromViolationsEmbeddedExceptionAreReturned(): void
    {
        $message = MessageWithEmbeddedViolations::create()->withNestedObject(new NestedMessageWithEmbeddedViolations());

        $violationList = Validation::createValidator()->validate('123', [$constraint = new Length(max: 2)]);
        $originalException = new ViolationsEmbeddedExampleException($violationList);

        $violation = $this->matchOne($originalException, $message);

        // The message is not re-translated. It's a Validator-originated, not a Validation-callable-originated.
        self::assertSame(
            'This value is too long. It should have 2 characters or less.',
            $violation->getMessage(),
        );
        self::assertSame(
            'This value is too long. It should have {{ limit }} character or less.|This value is too long. It should have {{ limit }} characters or less.',
            $violation->getMessageTemplate(),
        );

        if (version_compare((string)InstalledVersions::getVersion('symfony/validator'), '8.2', '>=')) {
            self::assertSame([
                '{{ value }}' => '"123"',
                '{{ limit }}' => 2,
                '{{ max }}' => 2,
                '{{ value_length }}' => 3,
            ], $violation->getParameters());
        }

        self::assertSame(2, $violation->getPlural());
        self::assertSame($message, $violation->getRoot());
        self::assertSame('nestedObject.violationListCapturedProperty', $violation->getPropertyPath());
        self::assertSame('123', $violation->getInvalidValue());
        self::assertSame(Length::TOO_LONG_ERROR, $violation->getCode());
        self::assertSame($constraint, $violation->getConstraint());
        self::assertNull($violation->getCause());
    }

    /**
     * {@see Validation::createCallable()} eagerly translates with the server-default locale,
     * so the formatter must re-translate to honour the request's Accept-Language.
     */
    public function testValidationFailedExceptionMessageIsRetranslated(): void
    {
        $message = MessageWithEmbeddedViolations::create();

        $validation = Validation::createCallable(new Length(max: 3));

        $originalException = self::catchException(
            static fn(): mixed => $validation('matched!'),
            ValidationFailedException::class,
        );

        $violation = $this->matchOne($originalException, $message);

        // Message is re-translated, as it's from Validation::class exception
        self::assertSame(
            're-translated [domain]: This value is too long. It should have 3 character or less.|This value is too long. It should have 3 characters or less. ',
            $violation->getMessage(),
        );
        self::assertSame('matchedProperty', $violation->getPropertyPath());
    }

    public function testManuallyThrownValidationFailedExceptionIsNotRetranslated(): void
    {
        $message = MessageWithEmbeddedViolations::create();

        $violations = Validation::createValidator()->validate('matched!', [new Length(max: 3)]);
        // Not thrown from Validation::createCallable(), so it's not re-translated
        $originalException = new ValidationFailedException('matched!', $violations);

        $violation = $this->matchOne($originalException, $message);

        // The message is kept "as is":
        self::assertSame(
            'This value is too long. It should have 3 characters or less.',
            $violation->getMessage(),
        );
        self::assertSame('matchedProperty', $violation->getPropertyPath());
    }

    private function matchOne(Throwable $originalException, MessageWithEmbeddedViolations $message): ConstraintViolation
    {
        $violationList = $this->mapper->map($originalException, $message);

        self::assertNotNull($violationList);
        self::assertCount(1, $violationList);

        $violation = $violationList[0];
        self::assertInstanceOf(ConstraintViolation::class, $violation);

        return $violation;
    }
}
