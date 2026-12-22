<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Tests\Fixture\CognitiveComplexity\FunctionLikeCognitiveComplexityRule;

enum BackedEnumWithMethod: string
{
    case Admin = 'admin';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::User => 'Regular User',
        };
    }
}
