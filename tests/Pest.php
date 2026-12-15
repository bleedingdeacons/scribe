<?php

declare(strict_types=1);

// Pest configuration. The registry is static, so every spec starts and ends
// with nothing attached to it, and with an error log of its own to read.

use Scribe\LoggerRegistry;

pest()
    ->beforeEach(function () {
        LoggerRegistry::clear();

        $this->errorLogFile = (string) tempnam(sys_get_temp_dir(), 'scribe');
        $this->previousErrorLog = (string) ini_get('error_log');
        ini_set('error_log', $this->errorLogFile);
    })
    ->afterEach(function () {
        LoggerRegistry::clear();

        ini_set('error_log', $this->previousErrorLog);
        unlink($this->errorLogFile);
    })
    ->in('Unit');

/**
 * The lines in the PHP error log, without the time PHP puts before each.
 *
 * @return list<string>
 */
function errorLogLines(string $file): array
{
    return array_map(
        static fn (string $line): string => (string) preg_replace('/^\[[^\]]+\] /', '', $line),
        file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [],
    );
}
