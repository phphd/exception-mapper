<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchMessageToTranslate;

use LogicException;
use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Violation;
use PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Attribute;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name\FullyQualified;
use Rector\Rector\AbstractRector;

use function sprintf;

/** Converts #[Catch_(message: 'translation.key')] into #[Catch_(format: new Violation(message: new Translate('translation.key')))] */
final class CatchMessageToTranslateRector extends AbstractRector
{
    /** @return list<class-string<Node>> */
    public function getNodeTypes(): array
    {
        return [Attribute::class];
    }

    public function refactor(Node $node): ?Attribute
    {
        if (!$node instanceof Attribute || !$this->isName($node->name, Catch_::class)) {
            return null;
        }

        $message = $this->findArg($node, 'message');

        if (null === $message) {
            return null;
        }

        if (null !== $this->findArg($node, 'format')) {
            throw new LogicException(sprintf(
                '#[Catch_] (line %d) has both `message:` and `format:`. `message:` was removed: move it into the formatter, or drop it, then run Rector again.',
                $message->getStartLine(),
            ));
        }

        $translate = new New_(new FullyQualified(Translate::class), [new Arg($message->value)]);

        $message->name = new Identifier('format');
        $message->value = new New_(new FullyQualified(Violation::class), [new Arg($translate, name: new Identifier('message'))]);

        return $node;
    }

    private function findArg(Attribute $attribute, string $name): ?Arg
    {
        foreach ($attribute->args as $arg) {
            if ($arg->name?->toString() === $name) {
                return $arg;
            }
        }

        return null;
    }
}
