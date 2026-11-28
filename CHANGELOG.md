# Changelog

All notable changes to this project will be documented in this file.

## Unreleased - 2026-03-31
### Added
- JSON snapshots for create, update, and delete events.
- Delete snapshots stored in `old_value`.
- Basic PHPUnit tests with Orchestra Testbench.
- GitHub Actions CI workflow.
- README examples for create/update/delete JSON.

### Changed
- Removed the unused `field` column from the model_changes schema.
- Documentation updated for Laravel 10 - 13 compatibility.
- Minimum PHP version is now 8.1 (required by Laravel 10).
- `model_id` and `user_id` are now strings to support UUID/ULID keys.
- Updates are logged on `updated` instead of `updating`, so cancelled saves are not logged.
- Attributes in the model's `$hidden` are never logged.
- CI tests every supported Laravel version (10 - 13).

### Fixed
- .gitignore now excludes vendor and PHPUnit cache files.
- Migration publish path and tag (`model-change-logger-migrations`).
