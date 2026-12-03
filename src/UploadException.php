<?php
declare(strict_types=1);

namespace UploadInterop\Impl;

use RuntimeException;
use UploadInterop\Interface\UploadThrowable;

class UploadException extends RuntimeException implements UploadThrowable
{
}
