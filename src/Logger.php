<?php

declare(strict_types=1);

namespace Scribe;

/**
 * One channel of a log: what a plugin writes to.
 *
 * The eight levels are PSR-3's. Implementations must not throw: a plugin logs
 * in its error paths, where a second failure would hide the first.
 *
 * Released plugins implement and call this, and only one copy of Scribe is
 * loaded per request, so a method is never added, removed or changed here.
 * Something new goes in an interface of its own.
 */
interface Logger
{
    /**
     * @param array<string, mixed> $context
     */
    public function emergency(string $message, array $context = []): void;

    /**
     * @param array<string, mixed> $context
     */
    public function alert(string $message, array $context = []): void;

    /**
     * @param array<string, mixed> $context
     */
    public function critical(string $message, array $context = []): void;

    /**
     * @param array<string, mixed> $context
     */
    public function error(string $message, array $context = []): void;

    /**
     * @param array<string, mixed> $context
     */
    public function warning(string $message, array $context = []): void;

    /**
     * @param array<string, mixed> $context
     */
    public function notice(string $message, array $context = []): void;

    /**
     * @param array<string, mixed> $context
     */
    public function info(string $message, array $context = []): void;

    /**
     * @param array<string, mixed> $context
     */
    public function debug(string $message, array $context = []): void;
}
