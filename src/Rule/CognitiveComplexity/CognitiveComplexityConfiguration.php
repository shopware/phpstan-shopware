<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Rule\CognitiveComplexity;

/**
 * Holds the `cognitive_complexity` parameters of complexity.neon.
 *
 * @internal
 */
final class CognitiveComplexityConfiguration
{
    /**
     * @param array{function: int, class: int} $parameters
     */
    public function __construct(
        private readonly array $parameters,
    ) {}

    public function getMaxFunctionComplexity(): int
    {
        return $this->parameters['function'];
    }

    public function getMaxClassComplexity(): int
    {
        return $this->parameters['class'];
    }
}
