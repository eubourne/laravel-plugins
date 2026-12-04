# Changelog

## v1.4.1

### Fixed
* Plugin listener paths are now stored as a plain array. Before, each application boot wrapped Laravel's event discovery paths in another lazy collection, so long test runs that boot the app once per test eventually failed with a stack overflow.

## v1.4.0

### Added
* Laravel 13 compatibility, verified with PHP 8.6. The minimum PHP version remains 8.3.
* Integration tests for plugin discovery, service providers, routes, translations, and Artisan commands. Run them with `composer test`.

### Fixed
* Updated nullable parameter declarations for compatibility with newer PHP versions.
* Prevented a PHP deprecation when a plugin group has no scan path.

## v1.3.1

### Fixed
* Resolved an issue with initialization of collections with `collect()` function.

## v1.3.0

* **Added Laravel 12 Support**

## v1.2.0

## Added
* Event discovery.
* Event subscribers array property in service provider.
* Schedule method in service provider.

## v1.1.2

### Fixed
* Prevented `Class "" does not exist` error by ensuring `Route::middleware()` receives an empty array when middleware is null.

## v1.1.1

### Fixed
* Resolved an issue in `PluginLoader` where attempting to instantiate plugin classes with incorrect constructors or abstract definitions caused errors.
* Now using Reflection to validate that classes extend/implement `Plugin` and have compatible constructors before instantiation.

## v1.1.0

### Added
* plugin:install Artisan command.
* New methods for easier access to plugin data.
* Configurable plugin descriptor suffix.

### Improved
* Optimized plugin instance initialization process.

### Fixed
* Corrected plugin configuration source priority.

## v1.0.0

Initial commit.
