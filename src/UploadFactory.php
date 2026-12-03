<?php
declare(strict_types=1);

namespace UploadInterop\Impl;

use UploadInterop\Interface\UploadStruct;
use UploadInterop\Interface\UploadStructFactory;
use UploadInterop\Interface\UploadTypeAliases;

/**
 * @phpstan-import-type upload_files_array from UploadTypeAliases
 * @phpstan-import-type upload_files_group_array from UploadTypeAliases
 * @phpstan-import-type upload_files_item_array from UploadTypeAliases
 * @phpstan-import-type upload_structs_array from UploadTypeAliases
 */
class UploadFactory implements UploadStructFactory
{
    /**
     * @inheritdoc
     * @return Upload
     */
    public function newUpload(
        string $tmp_name,
        int $error,
        ?string $name = null,
        ?string $full_path = null,
        ?string $type = null,
        ?int $size = null,
    ) : UploadStruct
    {
        return new Upload($tmp_name, $error, $name, $full_path, $type, $size);
    }

    /**
     * @inheritdoc
     */
    public function newUploadsFromFiles(array $files) : array
    {
        $uploads = [];

        foreach ($files as $field => $value) {
            /** @phpstan-ignore function.alreadyNarrowedType (a nested call can pass any value) */
            if (! is_array($value)) {
                throw new UploadException(
                    "Expected array at '{$field}', actually "
                        . get_debug_type($value)
                        . '.',
                );
            }

            /** @var upload_files_item_array|upload_files_group_array|upload_files_array $value */
            $uploads[$field] = $this->parseFilesValue($value);
        }

        /** @var upload_structs_array $uploads */
        return $uploads;
    }

    /**
     * @param upload_files_array|upload_files_group_array|upload_files_item_array $value
     * @return UploadStruct|upload_structs_array
     */
    protected function parseFilesValue(array $value) : array|UploadStruct
    {
        if (is_string($value['tmp_name'] ?? null)) {
            $this->assertItem($value);

            /** @var upload_files_item_array $value */
            return $this->newUpload(
                $value['tmp_name'],
                $value['error'],
                $value['name'] ?? null,
                $value['full_path'] ?? null,
                $value['type'] ?? null,
                $value['size'] ?? null,
            );
        }

        if (
            is_array($value['tmp_name'] ?? null)
            && is_array($value['error'] ?? null)
        ) {
            /** @var upload_files_group_array $value */
            return $this->parseFilesGroup($value);
        }

        /** @var upload_files_array $value */
        return $this->newUploadsFromFiles($value);
    }

    /**
     * @param upload_files_group_array $group
     * @return upload_structs_array
     */
    protected function parseFilesGroup(array $group) : array
    {
        foreach (['name', 'full_path', 'type', 'size'] as $field) {
            /** @phpstan-ignore booleanNot.alwaysFalse, booleanAnd.alwaysFalse (PHP can build a group whose name is a string) */
            if (isset($group[$field]) && ! is_array($group[$field])) {
                throw new UploadException(
                    "Expected array {$field}, actually "
                        . get_debug_type($group[$field])
                        . '.',
                );
            }
        }

        $files = [];

        foreach ($group['tmp_name'] as $key => $ignore) {
            $files[$key]['tmp_name'] = $group['tmp_name'][$key];
            $files[$key]['error'] = $group['error'][$key] ?? null;
            $files[$key]['name'] = $group['name'][$key] ?? null;
            $files[$key]['full_path'] = $group['full_path'][$key] ?? null;
            $files[$key]['type'] = $group['type'][$key] ?? null;
            $files[$key]['size'] = $group['size'][$key] ?? null;
        }

        /** @var upload_files_array $files */
        return $this->newUploadsFromFiles($files);
    }

    /**
     * @param array<array-key, mixed> $item
     */
    protected function assertItem(array $item) : void
    {
        if (! is_int($item['error'] ?? null)) {
            throw new UploadException(
                'Expected int error, actually '
                    . get_debug_type($item['error'] ?? null)
                    . '.',
            );
        }

        foreach (['name', 'full_path', 'type'] as $key) {
            if (! is_string($item[$key] ?? '')) {
                throw new UploadException(
                    "Expected string {$key}, actually "
                        . get_debug_type($item[$key])
                        . '.',
                );
            }
        }

        if (! is_int($item['size'] ?? 0)) {
            throw new UploadException(
                'Expected int size, actually '
                    . get_debug_type($item['size'])
                    . '.',
            );
        }
    }
}
