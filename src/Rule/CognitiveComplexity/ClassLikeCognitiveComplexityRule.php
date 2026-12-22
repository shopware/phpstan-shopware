<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Rule\CognitiveComplexity;

use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Enum_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports classes and enums whose summed method complexity exceeds `cognitive_complexity.class`.
 *
 * Ported from tomasvotruba/cognitive-complexity 1.3.0, Copyright (c) 2022-present Tomáš Votruba, MIT License (see LICENSE in this directory).
 *
 * @implements Rule<InClassNode>
 */
final class ClassLikeCognitiveComplexityRule implements Rule
{
    /**
     * Same identifier as tomasvotruba/cognitive-complexity, so existing baselines and ignores keep working.
     */
    public const ERROR_IDENTIFIER = 'complexity.classLike';

    public const ERROR_MESSAGE = 'Class cognitive complexity is %d, keep it under %d';

    public function __construct(
        private readonly CognitiveComplexityAnalyzer $analyzer,
        private readonly CognitiveComplexityConfiguration $configuration,
    ) {}

    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $classLike = $node->getOriginalNode();
        if (!$classLike instanceof Class_ && !$classLike instanceof Enum_) {
            return [];
        }

        $complexity = $this->analyzer->analyzeClassLike($classLike);
        $maxComplexity = $this->configuration->getMaxClassComplexity();
        if ($complexity <= $maxComplexity) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(self::ERROR_MESSAGE, $complexity, $maxComplexity))
                ->identifier(self::ERROR_IDENTIFIER)
                ->build(),
        ];
    }
}
