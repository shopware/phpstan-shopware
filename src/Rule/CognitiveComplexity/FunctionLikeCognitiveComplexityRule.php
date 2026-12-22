<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Rule\CognitiveComplexity;

use PhpParser\Node;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports functions and methods whose cognitive complexity exceeds `cognitive_complexity.function`.
 *
 * Ported from tomasvotruba/cognitive-complexity 1.3.0, Copyright (c) 2022-present Tomáš Votruba, MIT License (see LICENSE in this directory).
 *
 * @implements Rule<FunctionLike>
 */
final class FunctionLikeCognitiveComplexityRule implements Rule
{
    /**
     * Same identifier as tomasvotruba/cognitive-complexity, so existing baselines and ignores keep working.
     */
    public const ERROR_IDENTIFIER = 'complexity.functionLike';

    public const ERROR_MESSAGE = 'Cognitive complexity for "%s" is %d, keep it under %d';

    public function __construct(
        private readonly CognitiveComplexityAnalyzer $analyzer,
        private readonly CognitiveComplexityConfiguration $configuration,
    ) {}

    public function getNodeType(): string
    {
        return FunctionLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if (!$node instanceof ClassMethod && !$node instanceof Function_) {
            return [];
        }

        $complexity = $this->analyzer->analyzeFunctionLike($node);
        $maxComplexity = $this->configuration->getMaxFunctionComplexity();
        if ($complexity <= $maxComplexity) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                self::ERROR_MESSAGE,
                $this->resolveFunctionName($node, $scope),
                $complexity,
                $maxComplexity,
            ))
                ->identifier(self::ERROR_IDENTIFIER)
                ->build(),
        ];
    }

    private function resolveFunctionName(ClassMethod|Function_ $functionLike, Scope $scope): string
    {
        if ($functionLike instanceof Function_) {
            return $functionLike->name . '()';
        }

        $classReflection = $scope->getClassReflection();
        $prefix = $classReflection !== null ? $classReflection->getName() . '::' : '';

        return $prefix . $functionLike->name . '()';
    }
}
