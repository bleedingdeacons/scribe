<?php

declare(strict_types=1);

namespace Scribe;

/**
 * Logging for any class: `use` it and call self::logError() and the rest.
 *
 * Safe to call at any time. Where a line goes is {@see LoggerRegistry}'s to
 * decide, and it is asked for every line.
 *
 * Each plugin overrides logChannel() to log under its own name.
 */
trait HasLogger
{
    /**
     * The channel this class logs on. Unless overridden, the class's own name,
     * in lower case.
     */
    protected static function logChannel(): string
    {
        $parts = explode('\\', static::class);

        return strtolower(end($parts));
    }

    public static function log(): Logger
    {
        return LoggerRegistry::channel(static::logChannel());
    }

    /**
     * @param array<string, mixed> $context
     */
    public static function logEmergency(string $message, array $context = []): void
    {
        static::log()->emergency($message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    public static function logAlert(string $message, array $context = []): void
    {
        static::log()->alert($message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    public static function logCritical(string $message, array $context = []): void
    {
        static::log()->critical($message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    public static function logError(string $message, array $context = []): void
    {
        static::log()->error($message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    public static function logWarning(string $message, array $context = []): void
    {
        static::log()->warning($message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    public static function logNotice(string $message, array $context = []): void
    {
        static::log()->notice($message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    public static function logInfo(string $message, array $context = []): void
    {
        static::log()->info($message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    public static function logDebug(string $message, array $context = []): void
    {
        static::log()->debug($message, $context);
    }
}
