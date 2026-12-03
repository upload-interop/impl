# Change Log

## 1.1.0

- Add _UploadException_, thrown for a `$_FILES` value that fits no
  `upload_files_*` type instead of PHP's `TypeError`.

- _Upload_ refuses dynamic properties, and reading an undefined property, with
  an _UploadException_; `isset()` and `??` on one see it as unset.

- Ignore extra keys in an item array instead of throwing.

- A nested map with a key named `tmp_name` is no longer parsed as a group;
  only an array with both `tmp_name` and `error` as arrays is a group.

- A group whose `name`, `full_path`, `type`, or `size` is not an array throws
  an _UploadException_ instead of yielding one-character or null values.

## 1.0.0

Stable release.

## 1.0.0-dev1

Initial release.
