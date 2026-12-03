<?php
declare(strict_types=1);

namespace UploadInterop\Impl;

use UploadInterop\Interface\UploadStruct;

class Upload implements UploadStruct
{
    public function __construct(
        public readonly string $tmp_name,
        public readonly int $error,
        public readonly ?string $name,
        public readonly ?string $full_path,
        public readonly ?string $type,
        public readonly ?int $size,
    ) {
    }

    public function __get(string $name) : never
    {
        throw new UploadException(
            'Cannot read undefined property ' . static::class . "::\${$name}.",
        );
    }

    public function __set(string $name, mixed $value) : never
    {
        throw new UploadException(
            'Cannot create dynamic property ' . static::class . "::\${$name}.",
        );
    }

    // without this, ?? and a nested isset() call __get()
    public function __isset(string $name) : bool
    {
        return false;
    }
}
