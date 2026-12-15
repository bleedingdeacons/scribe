<?php

declare(strict_types=1);

namespace Scribe;

/**
 * The logger when none is attached: errors and worse go to the PHP error log,
 * so that a real failure leaves a trace, and everything below is dropped.
 *
 * The context is left out of the line. It can hold personal details, and the
 * PHP error log is kept less carefully than a logging plugin's own store.
 */
final class ErrorLogLogger implements Logger
{
    public function __construct(private readonly string $channel)
    {
    }

    public function emergency(string $message, array $context = []): void
    {
        $this->write('EMERGENCY', $message, $context);
    }

    public function alert(string $message, array $context = []): void
    {
        $this->write('ALERT', $message, $context);
    }

    public function critical(string $message, array $context = []): void
    {
        $this->write('CRITICAL', $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->write('ERROR', $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
    }

    public function notice(string $message, array $context = []): void
    {
    }

    public function info(string $message, array $context = []): void
    {
    }

    public function debug(string $message, array $context = []): void
    {
    }

    /**
     * @param array<string, mixed> $context
     */
    private function write(string $level, string $message, array $context): void
    {
        // One line per entry, whatever the message holds, so that text from a
        // request cannot pass itself off as another entry.
        $message = (string) preg_replace('/\R+/', ' ', $message);

        if ($context !== []) {
            $message .= ' (context not shown)';
        }

        error_log(sprintf('[%s] %s: %s', $this->channel, $level, $message));
    }
}
