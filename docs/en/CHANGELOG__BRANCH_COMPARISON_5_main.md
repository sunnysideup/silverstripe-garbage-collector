# Breaking changes: 5 -> main

Compared: `5` (4136fe1) -> `main` (a96c3a2), generated 2026-12-07.

## Summary

The `main` branch requires Silverstripe framework 6.3.10 or newer and drops the explicit PHP requirement. One generated SQL statement also changed its identifier quoting.

## Breaking changes

### PHP

- `ObsoleteTableCollector::getCollections()` now generates `DROP TABLE "name"` (double quotes) instead of `DROP TABLE 'name'` (single quotes). Single quotes were invalid identifier quoting on most databases, so statements that failed before may now run. Check any code or tests that match the old SQL string. Review which obsolete tables will actually be dropped before running the collector.

### Composer

- `silverstripe/framework` constraint changed from `^4.13 | ^5` to `^6.3.10`. Sites on Silverstripe 4 or 5 cannot install this branch. Upgrade to framework 6.3.10 or newer first.
- The `"php": "~8.0"` requirement was removed. PHP support now comes only from framework 6, so PHP 8.3 or newer is likely needed. (unconfirmed)
- The `require-dev` entries were removed: `phpunit/phpunit`, `squizlabs/php_codesniffer`, `tractorcow/silverstripe-fluent`, `silverstripe/versioned` and `symbiote/silverstripe-queuedjobs`. This only affects development of this module. If your project uses the Fluent or Versioned collectors, or `GarbageCollectorJob`, require those packages yourself. Check that the versions you use are compatible with framework 6.
