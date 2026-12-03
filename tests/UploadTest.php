<?php
declare(strict_types=1);

namespace UploadInterop\Impl;

use PHPUnit\Framework\Attributes\DataProvider;

class UploadTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @return array<string, array{callable(object) : mixed}>
     */
    public static function provideDynamicPropertyWrites() : array
    {
        return [
            'append' => [
                function (object $upload) : void {
                    /** @phpstan-ignore property.notFound, offsetAccess.nonOffsetAccessible */
                    $upload->extra[] = 1;
                },
            ],
            'element' => [
                function (object $upload) : void {
                    /** @phpstan-ignore property.notFound, offsetAccess.nonOffsetAccessible */
                    $upload->extra['k'] = 1;
                },
            ],
            'reference' => [
                function (object $upload) : void {
                    $reference = &$upload->extra;
                },
            ],
            'compound' => [
                function (object $upload) : void {
                    /** @phpstan-ignore property.notFound, assignOp.invalid */
                    $upload->extra .= 'x';
                },
            ],
            'increment' => [
                function (object $upload) : void {
                    /** @phpstan-ignore property.notFound, property.notFound, postInc.type */
                    $upload->extra ++;
                },
            ],
            'by-ref argument' => [
                function (object $upload) : void {
                    /** @phpstan-ignore property.notFound */
                    preg_match('/x/', 'x', $upload->extra);
                },
            ],
            'unset element' => [
                function (object $upload) : void {
                    /** @phpstan-ignore property.notFound, offsetAccess.nonOffsetAccessible */
                    unset($upload->extra['k']);
                },
            ],
        ];
    }

    public function testDynamicProperty() : void
    {
        $upload = new Upload('/tmp/calvin', 0, null, null, null, null);
        $property = 'extra';
        $this->expectException(UploadException::class);

        $this->expectExceptionMessage(
            'Cannot create dynamic property UploadInterop\Impl\Upload::$extra.',
        );

        /** @phpstan-ignore property.notFound */
        $upload->$property = 'x';
    }

    /**
     * @param callable(object) : mixed $write
     */
    #[DataProvider('provideDynamicPropertyWrites')]
    public function testDynamicPropertyWrites(callable $write) : void
    {
        $upload = new Upload('/tmp/calvin', 0, null, null, null, null);

        try {
            $write($upload);
            $this->fail('No exception thrown.');
        } catch (UploadException) {
            $this->assertSame(
                ['tmp_name', 'error', 'name', 'full_path', 'type', 'size'],
                array_keys(get_object_vars($upload)),
            );
        }
    }

    public function testUndefinedPropertyRead() : void
    {
        $upload = new Upload('/tmp/calvin', 0, null, null, null, null);
        $property = 'extra';
        $this->expectException(UploadException::class);

        $this->expectExceptionMessage(
            'Cannot read undefined property UploadInterop\Impl\Upload::$extra.',
        );

        /** @phpstan-ignore property.notFound, expr.resultUnused */
        $upload->$property;
    }

    public function testUndefinedPropertyIsNotSet() : void
    {
        $upload = new Upload('/tmp/calvin', 0, null, null, null, null);
        $property = 'extra';
        $this->assertFalse(isset($upload->$property));

        /** @phpstan-ignore offsetAccess.nonOffsetAccessible */
        $this->assertFalse(isset($upload->$property['k']));
        $this->assertNull($upload->$property ?? null);

        /** @phpstan-ignore offsetAccess.nonOffsetAccessible */
        $this->assertNull($upload->$property['k'] ?? null);
        $this->assertTrue(empty($upload->$property));
    }

    public function testNullPropertyIsNotSet() : void
    {
        $upload = new Upload('/tmp/calvin', 0, null, null, null, null);
        $this->assertFalse(isset($upload->name));
        $this->assertSame('/tmp/calvin', $upload->tmp_name);
    }
}
