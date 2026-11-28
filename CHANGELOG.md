# Changelog

All notable changes to this project will be documented in this file.

## 3.1.0 - 2026-11-28

### Added

- `user_type` column and `user()` relation on `ModelChange`. Run `php artisan migrate` after upgrading.
- Pruning of old records with `model:prune` (`prune_after_days` config, 365 by default).
- CI runs the test suite on MySQL 8.4 and PostgreSQL 17.

## 3.0.0 - 2026-11-28

### Breaking changes

- Dropped Laravel 10 support; minimum PHP version is now 8.2. Use 2.x on Laravel 10.
- `old_value`/`new_value` are cast to arrays (no more `json_decode()`) and `changed_at` to datetime.
- `model_type` uses the morph map alias (`getMorphClass()`) when one is defined.
- `model_id` and `user_id` are now strings to support UUID/ULID keys. Run `php artisan migrate` after upgrading.
- Attributes in the model's `$hidden` are never logged.

### Added

- `modelChanges()` relation on audited models and `model()` relation on `ModelChange`.
- `restored` event for soft delete restores.
- Index on `model_type` + `model_id`.
- CI tests every supported Laravel version (11 - 13).

### Fixed

- CI badge URL in the README.
- Migration publish path and tag (`model-change-logger-migrations`).
- Updates are logged on `updated` instead of `updating`, so cancelled saves are not logged.

## 2.0.0 - 2026-03-31

### Added

- JSON snapshots for create, update, and delete events.
- Delete snapshots stored in `old_value`.
- Basic PHPUnit tests with Orchestra Testbench.
- GitHub Actions CI workflow.
- README examples for create/update/delete JSON.

### Changed

- Removed the unused `field` column from the model_changes schema.
- Documentation updated for Laravel 10 - 13 compatibility.

### Fixed

- .gitignore now excludes vendor and PHPUnit cache files.
