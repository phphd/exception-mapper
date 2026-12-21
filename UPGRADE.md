This file contains notable (mostly breaking) changes to the library and migrating instructions \
for the changes not covered by automatic upgrade via Rector (see the "Upgrading" section in README.md).

## 2.0

* Removed: `PhPhD\ExceptionalValidation\Handler\ExceptionHandler` interface, \
  Removed: `phd_exceptional_validation.exception_handler` service.

  If you used these, you should implement `Symfony\Component\Messenger\Middleware\MiddlewareInterface` interface, \
  and reference `@phd_exceptional_validation` middleware service instead.

* Removed: `PhPhD\ExceptionalValidation\Formatter\ExceptionListViolationFormatter`. \
  Use `PhPhD\ExceptionMapper\Exception\ExceptionMatchList::format()` instead. 

* Changed: `PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\ExceptionMatchFormatter::format()`'s \
  return type: it returns an `ExceptionMatchFormat` instead of array-wrapping the violations in a list. \
  The mapper invokes the format with its services (e.g. `MatchViolationFormatterServices`), \
  and the format returns a single result (e.g. `ConstraintViolationInterface`).

* Renamed: `PhPhD\ExceptionalValidation\Capture` \
  was renamed into `PhPhD\ExceptionMapper\Object\Property\Catch_`. 

* Renamed: `PhPhD\ExceptionMapper\Object\Property\Catch_::$when` \
  was renamed into `$if`.

* Renamed: `PhPhD\ExceptionMapper\Object\Property\Catch_::$condition` \
  was renamed into `$match`.

* Renamed: `PhPhD\ExceptionMapper\Object\Property\Catch_::$formatter` \
  was renamed into `$format`.

* Removed: `PhPhD\ExceptionMapper\Object\Property\Catch_::$message`. \
  The message moved into the `Violation` formatter, which takes an exception match transcriber. \
  Use `format: new Violation(message: new Translate('exception.message'))`, \
  where `Violation` is `PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Formatter\Qualified\Symfony\Validator\Violation\Violation`, \
  and `Translate` is `PhPhD\ExceptionMapper\Object\Property\Catch_\Match\Transcriber\Translate`. \
  `ExceptionMapperSetList` converts a named `message:` automatically. \
  If `#[Catch_]` also specifies `format:`, Rector reports an error and leaves the file unchanged: \
  move the message into that formatter, or drop it, then run Rector again.

  Passing the message positionally will cause this error:
  > Parameter #2 `$from` of attribute class `PhPhD\ExceptionMapper\Object\Property\Catch_` constructor expects `array{class-string, non-empty-string}|class-string|null`,  
  > `'exception.message'` given.

* Added: the `lint:exception-mapper` command to validate the exception mappings have no errors. \
  See [Linter Docs](docs/mapping/linter.md).
