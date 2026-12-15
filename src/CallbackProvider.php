<?php

declare(strict_types=1);

namespace Scribe;

use Closure;

/**
 * A logger made from one function, which is given every line.
 *
 * The short way to attach something that only needs the lines, such as a
 * plugin's specs:
 *
 *     LoggerRegistry::bind(new CallbackProvider(
 *         static function (string $channel, string $level, string $message, array $context): void {
 *             // ...
 *         }
 *     ));
 *
 * Since v1.1.
 */
final class CallbackProvider implements LoggerProvider
{
    /**
     * @param Closure(string $channel, string $level, string $message, array<string, mixed> $context): void $write
     *        Given the channel, the level in lower case, the message and the
     *        context. Must not throw; see {@see Logger}.
     */
    public function __construct(private readonly Closure $write)
    {
    }

    public function channel(string $name): Logger
    {
        return new class ($name, $this->write) implements Logger {
            /**
             * @param Closure(string, string, string, array<string, mixed>): void $write
             */
            public function __construct(private readonly string $name, private readonly Closure $write)
            {
            }

            public function emergency(string $message, array $context = []): void
            {
                ($this->write)($this->name, 'emergency', $message, $context);
            }

            public function alert(string $message, array $context = []): void
            {
                ($this->write)($this->name, 'alert', $message, $context);
            }

            public function critical(string $message, array $context = []): void
            {
                ($this->write)($this->name, 'critical', $message, $context);
            }

            public function error(string $message, array $context = []): void
            {
                ($this->write)($this->name, 'error', $message, $context);
            }

            public function warning(string $message, array $context = []): void
            {
                ($this->write)($this->name, 'warning', $message, $context);
            }

            public function notice(string $message, array $context = []): void
            {
                ($this->write)($this->name, 'notice', $message, $context);
            }

            public function info(string $message, array $context = []): void
            {
                ($this->write)($this->name, 'info', $message, $context);
            }

            public function debug(string $message, array $context = []): void
            {
                ($this->write)($this->name, 'debug', $message, $context);
            }
        };
    }
}
