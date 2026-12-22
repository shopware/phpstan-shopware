<?php

declare(strict_types=1);

namespace Shopware\PhpStan\Tests\Rule\CognitiveComplexity;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PhpParser\NodeFinder;
use PhpParser\ParserFactory;
use PHPStan\Testing\PHPStanTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Shopware\PhpStan\Rule\CognitiveComplexity\CognitiveComplexityAnalyzer;

/**
 * Ported from tomasvotruba/cognitive-complexity 1.3.0, Copyright (c) 2022-present Tomáš Votruba, MIT License.
 *
 * @internal
 */
final class CognitiveComplexityAnalyzerTest extends PHPStanTestCase
{
    #[DataProvider('provideFixtures')]
    public function testAnalyzeFunctionLike(string $fixture, int $expectedComplexity): void
    {
        $analyzer = self::getContainer()->getByType(CognitiveComplexityAnalyzer::class);

        $complexity = $analyzer->analyzeFunctionLike(self::parseFirstFunctionLike(self::FIXTURE_DIR . '/' . $fixture));

        static::assertSame($expectedComplexity, $complexity);
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function provideFixtures(): iterable
    {
        yield 'nested loops and catch' => ['function_9.php.inc', 9];
        yield 'nested ifs and boolean operators' => ['function_6.php.inc', 6];
        yield 'switch' => ['switch_1.php.inc', 1];
        yield 'closure nesting' => ['closure_2.php.inc', 2];
        yield 'interface method' => ['interface_0.php.inc', 0];
        yield 'for with labeled break' => ['for_7.php.inc', 7];
        yield 'nested ternary' => ['ternary_3.php.inc', 3];
        yield 'backed enum method' => ['backed_enum_1.php.inc', 1];
        yield 'sibling nesting' => ['sibling_nesting_5.php.inc', 5];
        yield 'else if' => ['else_if_5.php.inc', 5];
        yield 'boolean sequence' => ['boolean_sequence_1.php.inc', 1];
        yield 'mixed boolean sequences' => ['boolean_sequence_4.php.inc', 4];
        yield 'nested match' => ['nested_match_3.php.inc', 3];
        yield 'arrow function nesting' => ['arrow_function_2.php.inc', 2];
    }

    public static function getAdditionalConfigFiles(): array
    {
        return [self::FIXTURE_DIR . '/config.neon'];
    }

    private const FIXTURE_DIR = __DIR__ . '/../fixtures/CognitiveComplexity/Analyzer';

    private static function parseFirstFunctionLike(string $file): ClassMethod|Function_
    {
        $code = file_get_contents($file);
        static::assertIsString($code);

        $nodes = (new ParserFactory())->createForHostVersion()->parse($code);
        static::assertNotNull($nodes);

        $functionLike = (new NodeFinder())->findFirst(
            $nodes,
            static fn(Node $node): bool => $node instanceof ClassMethod || $node instanceof Function_,
        );
        static::assertTrue($functionLike instanceof ClassMethod || $functionLike instanceof Function_);

        return $functionLike;
    }
}
