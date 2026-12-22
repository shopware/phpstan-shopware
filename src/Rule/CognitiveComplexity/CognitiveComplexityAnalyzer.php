<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Rule\CognitiveComplexity;

use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PhpParser\NodeTraverser;

/**
 * Measures cognitive complexity as described in https://www.sonarsource.com/resources/white-papers/cognitive-complexity/
 *
 * A score follows three rules:
 * - Ignore structures that allow multiple statements to be readably shorthanded into one
 * - Increment (add one) for each break in the linear flow of the code (B1 in the code comments)
 * - Increment when flow-breaking structures are nested (B3 in the code comments)
 *
 * Ported from tomasvotruba/cognitive-complexity 1.3.0, Copyright (c) 2022-present Tomáš Votruba, MIT License (see LICENSE in this directory).
 *
 * @internal
 */
final class CognitiveComplexityAnalyzer
{
    public function __construct(
        private readonly CognitiveComplexityDataCollector $dataCollector,
        private readonly NestingNodeVisitor $nestingNodeVisitor,
        private readonly ComplexityNodeVisitor $complexityNodeVisitor,
    ) {}

    /**
     * Sums the complexity of all methods of a class-like.
     */
    public function analyzeClassLike(ClassLike $classLike): int
    {
        $totalComplexity = 0;
        foreach ($classLike->getMethods() as $classMethod) {
            $totalComplexity += $this->analyzeFunctionLike($classMethod);
        }

        return $totalComplexity;
    }

    public function analyzeFunctionLike(ClassMethod|Function_ $functionLike): int
    {
        $this->dataCollector->reset();

        $nodeTraverser = new NodeTraverser();
        $nodeTraverser->addVisitor($this->nestingNodeVisitor);
        $nodeTraverser->addVisitor($this->complexityNodeVisitor);
        $nodeTraverser->traverse([$functionLike]);

        return $this->dataCollector->getCognitiveComplexity();
    }
}
