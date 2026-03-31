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

### Fixed
- .gitignore now excludes vendor and PHPUnit cache files.
