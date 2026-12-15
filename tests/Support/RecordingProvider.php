<?php

declare(strict_types=1);

namespace Scribe\Tests\Support;

use Scribe\Logger;
use Scribe\LoggerProvider;

/**
 * A logging plugin that keeps what it is given, as [channel, level, message,
 * context].
 */
final class RecordingProvider implements LoggerProvider
{
    /** @var list<array{string, string, string, array<string, mixed>}> */
    public array $lines = [];

    public function channel(string $name): Logger
    {
        return new class ($this, $name) implements Logger {
            public function __construct(private RecordingProvider $provider, private string $name)
            {
            }

            public function emergency(string $message, array $context = []): void
            {
                $this->provider->lines[] = [$this->name, 'emergency', $message, $context];
            }

            public function alert(string $message, array $context = []): void
            {
                $this->provider->lines[] = [$this->name, 'alert', $message, $context];
            }

            public function critical(string $message, array $context = []): void
            {
                $this->provider->lines[] = [$this->name, 'critical', $message, $context];
            }

            public function error(string $message, array $context = []): void
            {
                $this->provider->lines[] = [$this->name, 'error', $message, $context];
            }

            public function warning(string $message, array $context = []): void
            {
                $this->provider->lines[] = [$this->name, 'warning', $message, $context];
            }

            public function notice(string $message, array $context = []): void
            {
                $this->provider->lines[] = [$this->name, 'notice', $message, $context];
            }

            public function info(string $message, array $context = []): void
            {
                $this->provider->lines[] = [$this->name, 'info', $message, $context];
            }

            public function debug(string $message, array $context = []): void
            {
                $this->provider->lines[] = [$this->name, 'debug', $message, $context];
            }
        };
    }
}
