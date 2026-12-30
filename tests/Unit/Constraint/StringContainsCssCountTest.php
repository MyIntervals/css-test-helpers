<?php

declare(strict_types=1);

namespace Pelago\CssTestHelpers\Tests\Unit\Constraint;

use Pelago\CssTestHelpers\Constraint\StringContainsCssCount;
use Pelago\CssTestHelpers\Tests\Support\CssDataProviders;
use Pelago\CssTestHelpers\Tests\Support\TestStringConstraint;
use PHPUnit\Framework\TestCase;

/**
 * @covers \Pelago\CssTestHelpers\Constraint\StringContainsCssCount
 */
final class StringContainsCssCountTest extends TestCase
{
    use CssDataProviders;
    use TestStringConstraint;

    protected function setUp(): void
    {
        $this->subject = new StringContainsCssCount(0, '');
    }

    /**
     * @test
     */
    public function toStringReturnsDescriptionOfCssCount(): void
    {
        $subject = new StringContainsCssCount(2, 'a');

        $result = $subject->toString();

        self::assertSame('contains exactly 2 occurrence(s) of CSS `a`', $result);
    }

    /**
     * @test
     *
     * @param non-empty-string $needle
     * @param non-empty-string $haystack
     *
     * @dataProvider provideCssNeedleNotFoundInHaystack
     */
    public function matchesHaystackNotContainingNeedleWithZeroCount(string $needle, string $haystack): void
    {
        $subject = new StringContainsCssCount(0, $needle);

        $result = $subject->evaluate($haystack, '', true);

        self::assertTrue($result);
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
    public function notMatchesHaystackContainingNeedleWithZeroCount(string $needle, string $haystack): void
    {
        $subject = new StringContainsCssCount(0, $needle);

        $result = $subject->evaluate($haystack, '', true);

        self::assertFalse($result);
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
    public function matchesHaystackContainingExactlyOneNeedleWithCountOfOne(string $needle, string $haystack): void
    {
        $subject = new StringContainsCssCount(1, $needle);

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
    public function notMatchesHaystackNotContainingNeedleWithCountOfOne(string $needle, string $haystack): void
    {
        $subject = new StringContainsCssCount(1, $needle);

        $result = $subject->evaluate($haystack, '', true);

        self::assertFalse($result);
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
    public function notMatchesHaystackContainingNeedleTwiceWithCountOfOne(string $needle, string $haystack): void
    {
        $subject = new StringContainsCssCount(1, $needle);

        $result = $subject->evaluate($haystack . $haystack, '', true);

        self::assertFalse($result);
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
    public function matchesHaystackContainingNeedleTwiceWithCountOfTwo(string $needle, string $haystack): void
    {
        $subject = new StringContainsCssCount(2, $needle);

        $result = $subject->evaluate($haystack . $haystack, '', true);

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
    public function notMatchesHaystackNotContainingNeedleWithCountOfTwo(string $needle, string $haystack): void
    {
        $subject = new StringContainsCssCount(2, $needle);

        $result = $subject->evaluate($haystack, '', true);

        self::assertFalse($result);
    }

    /**
     * @test
     *
     * @dataProvider provideEquivalentCss
     * @dataProvider provideEquivalentCssInStyleTags
     * @dataProvider provideCssNeedleFoundInLargerHaystack
     */
    public function notMatchesHaystackContainingExactlyOneNeedleWithCountOfTwo(string $needle, string $haystack): void
    {
        $subject = new StringContainsCssCount(2, $needle);

        $result = $subject->evaluate($haystack, '', true);

        self::assertFalse($result);
    }
}
