<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Tests\Rule\CognitiveComplexity;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use Shopware\PhpStan\Rule\CognitiveComplexity\ClassLikeCognitiveComplexityRule;

/**
 * Ported from tomasvotruba/cognitive-complexity 1.3.0, Copyright (c) 2022-present Tomáš Votruba, MIT License.
 *
 * @extends RuleTestCase<ClassLikeCognitiveComplexityRule>
 * @internal
 */
final class ClassLikeCognitiveComplexityRuleTest extends RuleTestCase
{
    private const FIXTURE_DIR = __DIR__ . '/../fixtures/CognitiveComplexity/ClassLikeCognitiveComplexityRule';

    public function testReportsClass(): void
    {
        $this->analyse([self::FIXTURE_DIR . '/ClassWithManyComplexMethods.php'], [
            ['Class cognitive complexity is 54, keep it under 50', 7],
        ]);
    }

    public function testReportsEnum(): void
    {
        $this->analyse([self::FIXTURE_DIR . '/EnumWithManyComplexMethods.php'], [
            ['Class cognitive complexity is 54, keep it under 50', 7],
        ]);
    }

    public function testIgnoresClassBelowLimit(): void
    {
        $this->analyse([self::FIXTURE_DIR . '/SimpleCommand.php'], []);
    }

    public function testUsesUpstreamIdentifier(): void
    {
        $errors = $this->gatherAnalyserErrors([self::FIXTURE_DIR . '/ClassWithManyComplexMethods.php']);

        static::assertCount(1, $errors);
        static::assertSame('complexity.classLike', $errors[0]->getIdentifier());
    }

    public static function getAdditionalConfigFiles(): array
    {
        return [self::FIXTURE_DIR . '/config.neon'];
    }

    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(ClassLikeCognitiveComplexityRule::class);
    }
}
