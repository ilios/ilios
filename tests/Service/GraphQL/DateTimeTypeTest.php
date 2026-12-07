<?php

declare(strict_types=1);

namespace App\Tests\Service\GraphQL;

use App\Service\GraphQL\DateTimeType;
use App\Tests\TestCase;
use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use GraphQL\Language\AST\NullValueNode;
use GraphQL\Language\AST\StringValueNode;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use stdClass;

#[CoversClass(DateTimeType::class)]
final class DateTimeTypeTest extends TestCase
{
    protected DateTimeType $type;
    public function setUp(): void
    {
        parent::setUp();
        $this->type = new DateTimeType();
    }

    public function tearDown(): void
    {
        parent::tearDown();
        unset($this->type);
    }

    public function testGetInstance(): void
    {
        $t1 = DateTimeType::getInstance();
        $t2 = DateTimeType::getInstance();
        $this->assertSame($t1, $t2);
    }

    #[DataProvider('serializeProvider')]
    public function testSerialize(DateTimeInterface $dt): void
    {
        $serialized = $this->type->serialize($dt);
        $this->assertEquals(
            $dt->format(DateTimeInterface::ATOM),
            $serialized
        );
    }

    public function testParseValue(): void
    {
        $value = new DateTimeImmutable()->format('c');
        $parsedDate = $this->type->parseValue($value);
        $this->assertEquals($value, $parsedDate->format('c'));
    }

    #[DataProvider('parseInvalidInputTypeProvider')]
    public function testParseValueFailsOnInvalidInputType(int|object|float|bool|null $value): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->type->parseValue($value);
    }

    public function testParseValueFailsOnInvalidDateTimeFormat(): void
    {
        $value = new DateTimeImmutable()->format('r');
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIsOrContains(
            sprintf(
                'DateTime type expects input value to be ISO 8601 compliant. Given invalid value "%s"',
                $value
            )
        );
        $this->type->parseValue($value);
    }

    public function testParseLiteral(): void
    {
        $value = new DateTimeImmutable()->format('c');
        $node = new StringValueNode([]);
        $node->value = $value;
        $dt = $this->type->parseLiteral($node);
        $this->assertEquals($value, $dt->format('c'));

        // parsing a non-string value node always returns NULL
        // we're not going to loop over all possible node types here,
        // instead we'll use the NullValueNode as a stand-in.
        $node = new NullValueNode([]);
        $this->assertNull($this->type->parseLiteral($node));
    }

    public function testParseLiteralFailsOnInvalidDateTimeFormat(): void
    {
        $node = new StringValueNode([]);
        $node->value =  new DateTimeImmutable()->format('r');
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIsOrContains(
            sprintf(
                'DateTime type expects input value to be ISO 8601 compliant. Given invalid value "%s"',
                $node->value
            )
        );
        $this->type->parseLiteral($node);
    }

    public static function serializeProvider(): array
    {
        return [
            [new DateTimeImmutable()],
            [new DateTime()],
        ];
    }

    public static function parseInvalidInputTypeProvider(): array
    {
        return [
            [15],
            [true],
            [.5],
            [new stdClass()],
            [null],
        ];
    }
}
