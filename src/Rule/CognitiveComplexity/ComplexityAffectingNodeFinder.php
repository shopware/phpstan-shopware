<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Rule\CognitiveComplexity;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BinaryOp\BooleanAnd;
use PhpParser\Node\Expr\BinaryOp\BooleanOr;
use PhpParser\Node\Expr\BinaryOp\LogicalAnd;
use PhpParser\Node\Expr\BinaryOp\LogicalOr;
use PhpParser\Node\Expr\Match_;
use PhpParser\Node\Expr\Ternary;
use PhpParser\Node\Stmt\Break_;
use PhpParser\Node\Stmt\Catch_;
use PhpParser\Node\Stmt\Continue_;
use PhpParser\Node\Stmt\Do_;
use PhpParser\Node\Stmt\Else_;
use PhpParser\Node\Stmt\ElseIf_;
use PhpParser\Node\Stmt\For_;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\Goto_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\Switch_;
use PhpParser\Node\Stmt\While_;

/**
 * Ported from tomasvotruba/cognitive-complexity 1.3.0, Copyright (c) 2022-present Tomáš Votruba, MIT License (see LICENSE in this directory).
 *
 * @internal
 */
final class ComplexityAffectingNodeFinder
{
    /**
     * B1. Increments
     *
     * @var list<class-string<Node>>
     */
    private const INCREASING_NODE_TYPES = [
        If_::class,
        Else_::class,
        ElseIf_::class,
        Switch_::class,
        Match_::class,
        For_::class,
        Foreach_::class,
        While_::class,
        Do_::class,
        Catch_::class,
        Ternary::class,
    ];

    /**
     * B1. Increments once per sequence of like operators
     *
     * @var list<class-string<Node>>
     */
    private const BOOLEAN_OPERATOR_TYPES = [
        BooleanAnd::class,
        BooleanOr::class,
        LogicalAnd::class,
        LogicalOr::class,
    ];

    public function isIncrementingNode(Node $node): bool
    {
        if ($this->isInstanceOf($node, self::INCREASING_NODE_TYPES)) {
            return true;
        }

        return $this->isBreakingNode($node);
    }

    public function isBooleanOperator(Node $node): bool
    {
        return $this->isInstanceOf($node, self::BOOLEAN_OPERATOR_TYPES);
    }

    /**
     * B1. "goto LABEL", "break N" and "continue N"; a plain "break" or "continue" does not count
     */
    public function isBreakingNode(Node $node): bool
    {
        if ($node instanceof Goto_) {
            return true;
        }

        return ($node instanceof Break_ || $node instanceof Continue_) && $node->num instanceof Expr;
    }

    /**
     * @param list<class-string<Node>> $types
     */
    private function isInstanceOf(Node $node, array $types): bool
    {
        foreach ($types as $type) {
            if ($node instanceof $type) {
                return true;
            }
        }

        return false;
    }
}
