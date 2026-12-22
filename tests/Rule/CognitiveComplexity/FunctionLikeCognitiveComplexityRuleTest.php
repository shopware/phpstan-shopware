<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Tests\Rule\CognitiveComplexity;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use Shopware\PhpStan\Rule\CognitiveComplexity\FunctionLikeCognitiveComplexityRule;
use Shopware\PhpStan\Tests\Fixture\CognitiveComplexity\FunctionLikeCognitiveComplexityRule\ClassMethodOverComplicated;
use Shopware\PhpStan\Tests\Fixture\CognitiveComplexity\FunctionLikeCognitiveComplexityRule\VideoRepository;

/**
 * Ported from tomasvotruba/cognitive-complexity 1.3.0, Copyright (c) 2022-present Tomáš Votruba, MIT License.
 *
 * @extends RuleTestCase<FunctionLikeCognitiveComplexityRule>
 * @internal
 */
final class FunctionLikeCognitiveComplexityRuleTest extends RuleTestCase
{
    private const FIXTURE_DIR = __DIR__ . '/../fixtures/CognitiveComplexity/FunctionLikeCognitiveComplexityRule';

    public function testReportsFunction(): void
    {
        $this->analyse([self::FIXTURE_DIR . '/function.php.inc'], [
            ['Cognitive complexity for "someFunction()" is 9, keep it under 8', 3],
        ]);
    }

    public function testReportsClassMethods(): void
    {
        $this->analyse([self::FIXTURE_DIR . '/ClassMethodOverComplicated.php'], [
            ['Cognitive complexity for "' . ClassMethodOverComplicated::class . '::someMethod()" is 9, keep it under 8', 9],
        ]);

        $this->analyse([self::FIXTURE_DIR . '/VideoRepository.php'], [
            ['Cognitive complexity for "' . VideoRepository::class . '::findBySlug()" is 9, keep it under 8', 12],
        ]);
    }

    public function testBackedEnumMethodDoesNotCrash(): void
    {
        $this->analyse([self::FIXTURE_DIR . '/BackedEnumWithMethod.php'], []);
    }

    public function testUsesUpstreamIdentifier(): void
    {
        $errors = $this->gatherAnalyserErrors([self::FIXTURE_DIR . '/function.php.inc']);

        static::assertCount(1, $errors);
        static::assertSame('complexity.functionLike', $errors[0]->getIdentifier());
    }

    public static function getAdditionalConfigFiles(): array
    {
        return [self::FIXTURE_DIR . '/config.neon'];
    }

    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(FunctionLikeCognitiveComplexityRule::class);
    }
}
