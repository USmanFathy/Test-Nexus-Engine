# Changelog

## Unreleased — final layer restoration

- Retained metadata-driven import/export/template engines and existing mappings/tests.
- Added secure optional guest credentials, resource/context binding, expiry/revocation, authenticated identity precedence, and explicit system principals.
- Scoped status lists by creator/context and rejected client-selected identity/context/notification recipients.
- Added optional creator/verified-guest notifications with encrypted contacts, customizable channels/content, durable receipts, leases/retries, and failure isolation.
- Restored independent PHP worker competition/redelivery tests and reproducible measured benchmark tooling.
- Published all migrations, corrected counter casts, refreshed documentation and recorded actual verification evidence.
- Corrected the SQLite subprocess harness to exercise bounded transient-lock redelivery, and refreshed archive packaging to include untracked source and current evidence.

No package was published and no production database was migrated by this work.
