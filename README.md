# Upload-Interop Reference Implementation Package

[![PDS Skeleton](https://img.shields.io/badge/pds-skeleton-blue.svg?style=flat-square)](https://github.com/php-pds/skeleton)
[![PDS Composer Script Names](https://img.shields.io/badge/pds-composer--script--names-blue?style=flat-square)](https://github.com/php-pds/composer-script-names)

Reference implementation of [upload-interop/interface][].

## Installation

Install this package via [Composer][]:

```
$ composer require upload-interop/impl
```

## Usage

Create an array of _Upload_ instances from `$_FILES` like so:

```php
use UploadInterop\Impl\UploadFactory;

$uploads = new UploadFactory()->newUploadsFromFiles($_FILES);
```

PHPStan sees `$_FILES` as `array<mixed>`, which fails the factory's
`upload_files_array` parameter at level max. A
`/** @var upload_files_array $_FILES */` annotation, with the type imported from
_UploadTypeAliases_, lets it pass. PHPStan reads `@phpstan-import-type` only on
a class, interface, trait, or enum docblock, so place the import there and not
at the top level of a script or on a function.

* * *

[upload-interop/interface]: https://packagist.org/packages/upload-interop/interface
[Composer]: https://getcomposer.org
