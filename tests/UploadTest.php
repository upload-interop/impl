<?php
declare(strict_types=1);

namespace UploadInterop\Impl;

class UploadTest extends \PHPUnit\Framework\TestCase
{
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
}
