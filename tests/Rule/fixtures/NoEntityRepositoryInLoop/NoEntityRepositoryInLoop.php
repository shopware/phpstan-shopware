<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Tests\Rule\Fixtures;

use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;

class NoEntityRepositoryInLoop
{
    private EntityRepository $repository;

    public function __construct(EntityRepository $repository)
    {
        $this->repository = $repository;
    }

    public function badForLoop(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->repository->search(/* some criteria */);
        }
    }

    public function badForeachLoop(): void
    {
        $items = ['a', 'b', 'c'];
        foreach ($items as $item) {
            $this->repository->search(/* some criteria */);
        }
    }

    public function goodUsage(): void
    {
        // This is fine, not in a loop
        $this->repository->search(/* some criteria */);
    }

    public function goodForeachIterable(): void
    {
        foreach ($this->repository->search(/* some criteria */) as $entity) {
        }
    }

    public function badNestedLoops(): void
    {
        foreach ([1, 2] as $a) {
            foreach ([3, 4] as $b) {
                $this->repository->search(/* some criteria */);
            }
        }
    }
}
