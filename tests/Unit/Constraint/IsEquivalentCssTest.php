<?php

declare(strict_types=1);

namespace Pelago\CssTestHelpers\Tests\Unit\Constraint;

use Pelago\CssTestHelpers\Constraint\IsEquivalentCss;
use Pelago\CssTestHelpers\Tests\Support\CssDataProviders;
use Pelago\CssTestHelpers\Tests\Support\TestStringConstraint;
use PHPUnit\Framework\TestCase;

/**
 * @covers \Pelago\CssTestHelpers\Constraint\IsEquivalentCss
 */
final class IsEquivalentCssTest extends TestCase
{
    use CssDataProviders;
    use TestStringConstraint;

    protected function setUp(): void
    {
        $this->subject = new IsEquivalentCss('');
    }

    /**
     * @test
     */
    public function toStringReturnsDescriptionOfExpectedCss(): void
    {
        $subject = new IsEquivalentCss('a');

        $result = $subject->toString();

        self::assertSame('equals CSS `a`', $result);
    }

    /**
     * @test
     *
     * @param non-empty-string $css
     * @param non-empty-string $otherCss
     *
     * @dataProvider provideEquivalentCss
     * @dataProvider provideEquivalentCssInStyleTags
     */
    public function matchesEquivalentCss(string $css, string $otherCss): void
    {
        $subject = new IsEquivalentCss($css);

        $result = $subject->evaluate($otherCss, '', true);

        self::assertTrue($result);
    }

    /**
     * @test
     *
     * @param non-empty-string $css
     * @param non-empty-string $otherCss
     *
     * @dataProvider provideNonEquivalentCss
     */
    public function notMatchesNonEquivalentCss(string $css, string $otherCss): void
    {
        $subject = new IsEquivalentCss($css);

        $result = $subject->evaluate($otherCss, '', true);

        self::assertFalse($result);
    }

    /**
     * @return array<non-empty-string, array{0: non-empty-string, 1: non-empty-string}>
     */
    public static function provideNonEquivalentCss(): array
    {
        $datasets = self::provideCssNeedleNotFoundInHaystack() + self::provideCssNeedleFoundInLargerHaystack();

        $transposedDatasets = [];
        foreach ($datasets as $description => $dataset) {
            $transposedDatasets[$description . ' (transposed)'] = [$dataset[1], $dataset[0]];
        }

        return $datasets + $transposedDatasets;
    }
}
