<?php

declare(strict_types=1);

namespace Scribe\Tests\Support;

use Scribe\CallbackProvider;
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
        return (new CallbackProvider(
            function (string $channel, string $level, string $message, array $context): void {
                $this->lines[] = [$channel, $level, $message, $context];
            }
        ))->channel($name);
    }
}
