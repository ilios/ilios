<?php

declare(strict_types=1);

namespace App\Tests\Classes;

use App\Classes\UrlUtils;
use App\Tests\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

#[CoversClass(UrlUtils::class)]
final class UrlUtilsTest extends TestCase
{
    #[DataProvider('safePathUrlProvider')]
    public function testRequireSafePath(string $url): void
    {
        $this->assertEquals($url, UrlUtils::requireSafePath($url));
    }

    #[DataProvider('dotSegmentsUrlProvider')]
    public function testRequireSafePathFailsOnDotSegments(string $url): void
    {
        $this->expectExceptionMessageIsOrContains('URL path must not contain dot segments.');
        UrlUtils::requireSafePath($url);
    }

    public static function safePathUrlProvider(): array
    {
        return [
            ['https://example.org'],
            ['https://example.org/'],
            ['https://example.org/foo'],
        ];
    }

    public static function dotSegmentsUrlProvider(): array
    {
        return [
            ['https://example.org/..'],
            ['https://example.org/.'],
            ['https://example.org/../foo'],
            ['https://example.org/./foo'],
        ];
    }
}
