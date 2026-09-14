# Final verification — 2026-09-06

The current live tree contains the restored guest/system access, creator ownership, optional context, notifications, independent-worker concurrency tests and benchmark tooling. It was preserved as a separate checkpoint before finalization. No uploaded or older ZIP was extracted over it.

## Executed release checks

| Command | Result | Evidence |
| --- | --- | --- |
| `php vendor/bin/phpunit --exclude-group performance --log-junit verification/phpunit.xml` | **81 tests, 333 assertions; passed** | [tests.log](../verification/tests.log), [JUnit](../verification/phpunit.xml) |
| `php vendor/bin/phpstan analyse --memory-limit=512M --no-progress` | **No errors**, Larastan/PHPStan level 5 | [phpstan.log](../verification/phpstan.log) |
| `php vendor/bin/pint --test` | **Passed** | [format-check.log](../verification/format-check.log) |
| `composer validate --strict` | **composer.json is valid** | [composer.log](../verification/composer.log) |
| Documentation/source and local-link audit | **49 documents reviewed; no broken local links** | [documentation-audit.json](../verification/documentation-audit.json) |

The normal full suite is the repository's `composer test` scope, which explicitly excludes the separately opt-in performance group. Its final run took 6.237 seconds and reported 90.50 MiB PHP peak allocation. No 50k performance-group test or benchmark was rerun during this finalization, as requested.

Runtime: PHP 8.4.25, PHPUnit 11.5.56, Laravel 12.69.1, SQLite. The workspace supplied its PHP binary on PATH and invoked Composer via its local composer.phar; a standard PHP 8.4/Composer installation uses the commands above after `composer install`.

## Tests present in this archive

The 81 JUnit entries were checked against their actual source method names. The 81 normal methods in `tests/**/*Test.php` exclude `tests/Large/FiftyThousandStudentsTest.php`. The benchmark harness and explicitly invoked subprocess helper are separate from normal PHPUnit discovery. Prior conversation-only 76/310 totals were not used.

Coverage includes metadata/header mappings, options, CSV/XLSX imports, generated XLSX dropdown templates, split-sheet re-imports, relations/query counts, durable export revisions, retry/no-op behavior, dry-run/progress counters, user/guest/system ownership, optional tenancy, forged-context rejection, authenticated identity precedence, guest expiry/revocation/cross-guest denial, notifications and failure isolation.

The independent-process tests gate two PHP workers against the same import chunk, the same export revision, and separate chunks sharing import progress. They then redeliver jobs and verify committed rows, parts and counters remain correct. The first finalization attempt exposed SQLite lock contention in the separate-chunk case. The subprocess harness now exercises bounded queue-style redelivery for SQLite BUSY/LOCKED errors; other errors are not suppressed. The corrected suite passed. The initial failure log is retained as [tests-initial-attempt.log](../verification/tests-initial-attempt.log). Pint corrected spacing/integer-literal style in the two concurrency test files; no new product feature was added during finalization.

## Existing performance evidence

Five completed earlier runs remain in `benchmarks/results`: 10k CSV, 10k CSV import/XLSX export, 50k CSV, 100k CSV and 500k CSV. No new benchmarks were run. See [performance](performance.md) for exact measurements and methodology. The 1M start-only log has no completed JSON/result and is not cited as a completed benchmark. The 500k run measured 1,932.8 import rows/s and 14,956.7 export rows/s; PHP peaks were 42 MiB and 44.5 MiB respectively, on SQLite/local storage with in-process job execution.

Native MySQL/PostgreSQL locking, Redis/Horizon, S3 and host policies/tenant restoration require deployment validation. These checks do not claim production load certification or a strict export snapshot. Remaining boundaries are in [limitations](limitations.md).

## Final archive

`nexus-enterprise-import-export-FINAL-v2.zip` is generated from the live tree only after these checks and final documentation updates. It contains source, all migrations/configuration/routes, examples, actual test methods, benchmark tooling and retained results, composer.lock, documentation, logs/JUnit, a fresh checksum inventory and the tracked Git patch. Untracked source is included in full. Vendor/runtime binaries, caches and generated temporary database/spreadsheet fixtures are excluded; run `composer install` after extraction.

The archive tool reads the live files, regenerates `verification/archive-manifest.json`, checks ZIP CRCs and compares every included file against its SHA-256. The separate latest checkpoint remains available for recovery. No package was published and no production database was migrated.
