<?php

declare(strict_types=1);

namespace Pelago\CssTestHelpers\Tests\Unit\Constraint;

use Pelago\CssTestHelpers\Constraint\StringContainsCss;
use Pelago\CssTestHelpers\Tests\Support\CssDataProviders;
use Pelago\CssTestHelpers\Tests\Support\TestStringConstraint;
use PHPUnit\Framework\TestCase;

/**
 * @covers \Pelago\CssTestHelpers\Constraint\StringContainsCss
 */
final class StringContainsCssTest extends TestCase
{
    use CssDataProviders;
    use TestStringConstraint;

    protected function setUp(): void
    {
        $this->subject = new StringContainsCss('');
    }

    /**
     * @test
     */
    public function toStringReturnsDescriptionOfCssToFind(): void
    {
        $subject = new StringContainsCss('a');

        $result = $subject->toString();

        self::assertSame('contains CSS `a` (using regex `/a/`)', $result);
    }

    /**
     * @test
     *
     * @param non-empty-string $needle
     * @param non-empty-string $haystack
     *
     * @dataProvider provideEquivalentCss
     * @dataProvider provideEquivalentCssInStyleTags
     * @dataProvider provideCssNeedleFoundInLargerHaystack
     */
    public function matchesHaystackContainingNeedle(string $needle, string $haystack): void
    {
        $subject = new StringContainsCss($needle);

        $result = $subject->evaluate($haystack, '', true);

        self::assertTrue($result);
    }

    /**
     * @test
     *
     * @param non-empty-string $needle
     * @param non-empty-string $haystack
     *
     * @dataProvider provideCssNeedleNotFoundInHaystack
     */
    public function notMatchesHaystackNotContainingNeedle(string $needle, string $haystack): void
    {
        $subject = new StringContainsCss($needle);

        $result = $subject->evaluate($haystack, '', true);

        self::assertFalse($result);
    }
}
