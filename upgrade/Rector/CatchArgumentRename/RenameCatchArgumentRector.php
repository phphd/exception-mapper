<?php

declare(strict_types=1);

namespace PhPhD\ExceptionMapper\Upgrade\Rector\CatchArgumentRename;

use PhPhD\ExceptionMapper\Object\Property\Catch_;
use PhpParser\Node;
use PhpParser\Node\Attribute;
use PhpParser\Node\Identifier;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Webmozart\Assert\Assert;

/** Renames named arguments of #[Catch_], e.g. #[Catch_(when: ...)] into #[Catch_(if: ...)] */
final class RenameCatchArgumentRector extends AbstractRector implements ConfigurableRectorInterface
{
    /** @var array<string,string> old argument name => new argument name */
    private array $renames = [];

    public function configure(array $configuration): void
    {
        Assert::isMap($configuration);
        Assert::allString($configuration);

        $this->renames = $configuration;
    }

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

        $hasRenamed = false;

        foreach ($node->args as $arg) {
            $oldName = $arg->name?->toString();

            if (null === $oldName || !isset($this->renames[$oldName])) {
                continue;
            }

            $arg->name = new Identifier($this->renames[$oldName]);
            $hasRenamed = true;
        }

        return $hasRenamed ? $node : null;
    }
}
