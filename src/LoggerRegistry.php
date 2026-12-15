<?php

declare(strict_types=1);

namespace Scribe;

/**
 * Where a logging plugin attaches and every other plugin finds it.
 *
 * Each plugin ships its own copy of Scribe, but a class loads once per request,
 * so they all share this one registry whichever copy supplied it.
 *
 * There is always a logger. With nothing attached it is {@see ErrorLogLogger},
 * which keeps errors in the PHP error log and drops the rest.
 */
final class LoggerRegistry
{
    private static ?LoggerProvider $bound = null;

    private static ?LoggerProvider $default = null;

    /**
     * Attach a logger. It is used in place of the default, and of any logger
     * attached before it.
     */
    public static function bind(LoggerProvider $provider): void
    {
        self::$bound = $provider;
    }

    /**
     * Attach the logger to use when no other is. Sentinel's: another logging
     * plugin then takes over by being active, whichever of the two loads first.
     */
    public static function bindDefault(LoggerProvider $provider): void
    {
        self::$default = $provider;
    }

    /**
     * Whether a logger is attached, the default included.
     */
    public static function isBound(): bool
    {
        return self::provider() !== null;
    }

    /**
     * The logger for a channel. Do not keep it: lines written before the
     * logging plugin has loaded go to the PHP error log, and asking again for
     * each line is what moves them over once it has.
     */
    public static function channel(string $name): Logger
    {
        return self::provider()?->channel($name) ?? new ErrorLogLogger($name);
    }

    /**
     * Detach everything. For tests, which share one process.
     */
    public static function clear(): void
    {
        self::$bound = null;
        self::$default = null;
    }

    private static function provider(): ?LoggerProvider
    {
        return self::$bound ?? self::$default;
    }

    private function __construct()
    {
    }
}
