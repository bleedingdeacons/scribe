# Scribe — logging contract

[![CI](https://github.com/bleedingdeacons/scribe/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/bleedingdeacons/scribe/actions/workflows/ci.yml)
[![Semgrep](https://github.com/bleedingdeacons/scribe/actions/workflows/semgrep.yml/badge.svg?branch=main)](https://github.com/bleedingdeacons/scribe/actions/workflows/semgrep.yml)
[![Coverage Status](https://coveralls.io/repos/github/bleedingdeacons/scribe/badge.svg?branch=main)](https://coveralls.io/github/bleedingdeacons/scribe?branch=main)
![PHPStan](https://img.shields.io/badge/dynamic/yaml?url=https%3A%2F%2Fraw.githubusercontent.com%2Fbleedingdeacons%2Fscribe%2Fmain%2Fphpstan.neon.dist&query=%24.parameters.level&label=PHPStan&prefix=level%20&color=brightgreen)
![PHPCS](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fraw.githubusercontent.com%2Fbleedingdeacons%2Fscribe%2Fmain%2F.phpcs.xml.dist&query=%2Fruleset%2Frule%5B1%5D%2F%40ref&label=PHPCS&color=brightgreen)
![Version](https://img.shields.io/github/v/tag/bleedingdeacons/scribe?label=version&color=blue)
![PHP](https://img.shields.io/badge/php-8.5%2B-777bb4)
![Licence](https://img.shields.io/badge/licence-MIT%20(Modified)-green)

How the Bleeding Deacons plugins log, kept apart from what does the logging. **A Composer library, not a WordPress plugin**: it is never activated, and each plugin that logs ships it in `vendor/`.

A plugin writes through Scribe and does not know what is on the other end. A logging plugin attaches to Scribe and does not know who is writing. Sentinel is the suite's logger; another can take its place without any other plugin changing.

## What it ships

| Type | What it is |
|---|---|
| `Logger` | Interface. One channel, with the eight PSR-3 levels. |
| `LoggerProvider` | Interface. Gives out a `Logger` for a channel name. |
| `LoggerRegistry` | Where a logging plugin attaches, and where everything else asks for a channel. |
| `HasLogger` | Trait. `self::logError()` and the rest, for any class. |
| `ErrorLogLogger` | The logger when none is attached. |
| `CallbackProvider` | *From 1.1.* A logger made from one function, which is given every line. |

## Logging from a plugin

```php
final class MemberImporter
{
    use \Scribe\HasLogger;

    protected static function logChannel(): string
    {
        return 'reconcile';
    }

    public function import(): void
    {
        self::logError('Import failed', ['row' => 12]);
    }
}
```

Outside a class, such as in a plugin's main file, ask the registry:

```php
\Scribe\LoggerRegistry::channel('reconcile')->error('Could not start');
```

Both are safe at any time, once the plugin's `vendor/autoload.php` is loaded.

## Attaching a logger

Implement `LoggerProvider` and `Logger`, and attach the provider while the plugin's file loads:

```php
\Scribe\LoggerRegistry::bind(new MyLoggerProvider());
```

For something that only needs the lines, such as a plugin's specs, one function will do:

```php
\Scribe\LoggerRegistry::bind(new \Scribe\CallbackProvider(
    static function (string $channel, string $level, string $message, array $context): void {
        // ...
    }
));
```

`Logger` methods must not throw. Sentinel attaches with `bindDefault()` instead, so a logger attached with `bind()` is used in its place even when both plugins are active, whichever loads first.

## With no logger attached

Errors and worse go to the PHP error log, as `[reconcile] ERROR: Import failed (context not shown)`. Everything below an error is dropped. The context is left out because it can hold personal details.

This is also where lines go that are written before the logging plugin's file has loaded. The registry is asked for every line, so later ones reach the logger.

## Versions

Minor and patch releases only; Scribe stays on v1. WordPress loads one copy of a class per request, so every active plugin shares whichever copy loaded first, and it may be an older one than a plugin shipped with.

- The two interfaces never change. Something new goes in a type of its own.
- A plugin checks with `class_exists()` before using anything added after v1.0.

Releases are `vX.Y.Z` tags on `main`, made by hand once CI is green.
