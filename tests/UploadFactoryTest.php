<?php
declare(strict_types=1);

namespace UploadInterop\Impl;

use PHPUnit\Framework\Attributes\DataProvider;
use UploadInterop\Interface\UploadStruct;
use UploadInterop\Interface\UploadStructFactory;

class UploadFactoryTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function provideGroupFieldNotArray() : array
    {
        return [
            'name' => ['name'],
            'full_path' => ['full_path'],
            'type' => ['type'],
            'size' => ['size'],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideItemFieldNotString() : array
    {
        return [
            'name' => ['name'],
            'full_path' => ['full_path'],
            'type' => ['type'],
        ];
    }

    /**
     * @return UploadFactory
     */
    public function newUploadFactory() : UploadStructFactory
    {
        return new UploadFactory();
    }

    public function testUploadsArrayFilesFromItem() : void
    {
        $tmp_name = '/tmp/upload-interop';

        $actual = $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'photo' => [
                    'tmp_name' => $tmp_name,
                    'error' => 0,
                    'name' => 'calvin.jpg',
                    'full_path' => '/Users/watterson/Pictures/calvin.jpg',
                    'size' => 12345,
                    'type' => 'image/jpeg',
                ],
            ]);

        $this->assertCount(1, $actual);
        $this->assertInstanceOf(UploadStruct::class, $actual['photo']);
        $this->assertSame('calvin.jpg', $actual['photo']->name);

        /** @var array{profile: array{details: array{photo: UploadStruct}}} $actual */
        $actual = $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'profile' => [
                    'details' => [
                        'photo' => [
                            'tmp_name' => "{$tmp_name}-0",
                            'error' => 0,
                            'name' => 'hobbes.jpg',
                            'full_path' => '/Users/watterson/Pictures/hobbes.jpg',
                            'size' => 23456,
                            'type' => 'image/jpeg',
                        ],
                    ],
                ],
            ]);

        $this->assertCount(1, $actual);

        $this->assertSame(
            'hobbes.jpg',
            $actual['profile']['details']['photo']->name,
        );
    }

    public function testUploadsArrayFilesFromGroup() : void
    {
        $tmp_name = '/tmp/upload-interop';

        /** @var array{team: array{people: array{photos: UploadStruct[]}}} $actual */
        $actual = $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'team' => [
                    'people' => [
                        'photos' => [
                            'tmp_name' => [
                                0 => "{$tmp_name}-0",
                                1 => "{$tmp_name}-1",
                                2 => "{$tmp_name}-2",
                            ],
                            'error' => [0 => 0, 1 => 0, 2 => 0],
                            'name' => [
                                0 => 'calvin.jpg',
                                1 => 'hobbes.jpg',
                                2 => 'susie.jpg',
                            ],
                            'full_path' => [
                                0 => '/Users/watterson/Pictures/calvin.jpg',
                                1 => '/Users/watterson/Pictures/hobbes.jpg',
                                2 => '/Users/watterson/Pictures/susie.jpg',
                            ],
                            'size' => [0 => 12345, 1 => 23456, 2 => 45678],
                            'type' => [
                                0 => 'image/jpeg',
                                1 => 'image/jpeg',
                                2 => 'image/jpeg',
                            ],
                        ],
                    ],
                ],
            ]);

        $this->assertCount(3, $actual['team']['people']['photos']);

        $this->assertSame(
            'calvin.jpg',
            $actual['team']['people']['photos'][0]->name,
        );

        $this->assertSame(
            'hobbes.jpg',
            $actual['team']['people']['photos'][1]->name,
        );

        $this->assertSame(
            'susie.jpg',
            $actual['team']['people']['photos'][2]->name,
        );
    }

    public function testUploadsArrayFilesFromGroupNested() : void
    {
        $tmp_name = '/tmp/upload-interop';

        /** @var array{alter-egos: array<int, array{photo: UploadStruct[]}>} $actual */
        $actual = $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'alter-egos' => [
                    'tmp_name' => [
                        0 => [
                            'photo' => [
                                0 => "{$tmp_name}-0",
                                1 => "{$tmp_name}-1",
                                2 => "{$tmp_name}-2",
                            ],
                        ],
                    ],
                    'error' => [0 => ['photo' => [0 => 0, 1 => 0, 2 => 0]]],
                    'name' => [
                        0 => [
                            'photo' => [
                                0 => 'spaceman-spiff.jpg',
                                1 => 'stupendous-man.jpg',
                                2 => 'captain-napalm.jpg',
                            ],
                        ],
                    ],
                    'full_path' => [
                        0 => [
                            'photo' => [
                                0 => '/Users/watterson/Pictures/calvin.jpg',
                                1 => '/Users/watterson/Pictures/hobbes.jpg',
                                2 => '/Users/watterson/Pictures/susie.jpg',
                            ],
                        ],
                    ],
                    'size' => [
                        0 => ['photo' => [0 => 12345, 1 => 23456, 2 => 34567]],
                    ],
                    'type' => [
                        0 => [
                            'photo' => [
                                0 => 'image/jpeg',
                                1 => 'image/jpeg',
                                2 => 'image/jpeg',
                            ],
                        ],
                    ],
                ],
            ]);

        $this->assertCount(3, $actual['alter-egos'][0]['photo']);

        $this->assertSame(
            'spaceman-spiff.jpg',
            $actual['alter-egos'][0]['photo'][0]->name,
        );

        $this->assertSame(
            'stupendous-man.jpg',
            $actual['alter-egos'][0]['photo'][1]->name,
        );

        $this->assertSame(
            'captain-napalm.jpg',
            $actual['alter-egos'][0]['photo'][2]->name,
        );
    }

    public function testItemIgnoresExtraKeys() : void
    {
        /** @var array{photo: UploadStruct} $actual */
        $actual = $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'photo' => [
                    'tmp_name' => '/tmp/calvin',
                    'error' => 0,
                    'name' => 'calvin.jpg',
                    'extra' => 'x',
                    5 => 'y',
                ],
            ]);

        $this->assertSame('/tmp/calvin', $actual['photo']->tmp_name);
        $this->assertSame('calvin.jpg', $actual['photo']->name);
        $this->assertNull($actual['photo']->size);
    }

    public function testMapKeyedTmpName() : void
    {
        /** @var array{profile: array{tmp_name: UploadStruct}} $actual */
        $actual = $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'profile' => [
                    'tmp_name' => [
                        'tmp_name' => '/tmp/calvin',
                        'error' => 0,
                        'name' => 'calvin.jpg',
                    ],
                ],
            ]);

        $this->assertInstanceOf(
            UploadStruct::class,
            $actual['profile']['tmp_name'],
        );

        $this->assertSame('calvin.jpg', $actual['profile']['tmp_name']->name);
    }

    #[DataProvider('provideGroupFieldNotArray')]
    public function testGroupWithFieldNotArray(string $field) : void
    {
        // fields named h[name][], h, then h[] (likewise for each field)
        $group = [
            'tmp_name' => ['/tmp/calvin'],
            'error' => [0],
            $field => $field === 'size' ? 12345 : 'calvin.jpg',
        ];

        $this->expectException(UploadException::class);

        $this->expectExceptionMessage(
            "Expected array {$field}, actually "
                . ($field === 'size' ? 'int' : 'string')
                . '.',
        );

        $this->newUploadFactory()->newUploadsFromFiles(files: ['h' => $group]);
    }

    public function testNestedGroupWithFieldNotArray() : void
    {
        $this->expectException(UploadException::class);
        $this->expectExceptionMessage('Expected array name, actually string.');

        $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'h' => [
                    'tmp_name' => [0 => ['/tmp/calvin']],
                    'error' => [0 => [0]],
                    'name' => [0 => 'calvin.jpg'],
                ],
            ]);
    }

    public function testNonArrayValue() : void
    {
        $this->expectException(UploadException::class);

        $this->expectExceptionMessage(
            "Expected array at 'photo', actually string.",
        );

        /** @phpstan-ignore argument.type */
        $this->newUploadFactory()->newUploadsFromFiles(files: ['photo' => 'x']);
    }

    public function testItemWithArrayError() : void
    {
        // a field named h[error] followed by one named h
        $this->expectException(UploadException::class);
        $this->expectExceptionMessage('Expected int error, actually array.');

        $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'h' => [
                    'name' => 'two.txt',
                    'full_path' => 'two.txt',
                    'type' => 'text/plain',
                    'tmp_name' => '/tmp/two',
                    'error' => ['error' => 0],
                    'size' => 3,
                ],
            ]);
    }

    #[DataProvider('provideItemFieldNotString')]
    public function testItemWithArrayField(string $field) : void
    {
        // a field named h[name] followed by one named h (likewise for each field)
        $this->expectException(UploadException::class);
        $this->expectExceptionMessage("Expected string {$field}, actually array.");

        $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'h' => [
                    $field => [$field => 'one.txt'],
                    'tmp_name' => '/tmp/two',
                    'error' => 0,
                ],
            ]);
    }

    public function testGroupMissingError() : void
    {
        $this->expectException(UploadException::class);
        $this->expectExceptionMessage('Expected int error, actually null.');

        $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'photos' => [
                    'tmp_name' => [0 => '/tmp/calvin', 1 => '/tmp/hobbes'],
                    'error' => [0 => 0],
                ],
            ]);
    }

    public function testItemWithStringSize() : void
    {
        $this->expectException(UploadException::class);
        $this->expectExceptionMessage('Expected int size, actually string.');

        $this->newUploadFactory()
            ->newUploadsFromFiles(files: [
                'photo' => [
                    'tmp_name' => '/tmp/calvin',
                    'error' => 0,
                    'size' => '12345',
                ],
            ]);
    }
}
