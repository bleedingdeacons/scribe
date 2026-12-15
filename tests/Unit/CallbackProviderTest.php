<?php

declare(strict_types=1);

use Scribe\CallbackProvider;
use Scribe\LoggerRegistry;

covers(CallbackProvider::class);

it('gives the function each line, with its channel and level', function (string $level) {
    $lines = [];
    LoggerRegistry::bind(new CallbackProvider(
        static function (string $channel, string $level, string $message, array $context) use (&$lines): void {
            $lines[] = [$channel, $level, $message, $context];
        }
    ));

    LoggerRegistry::channel('amber')->{$level}('Saved', ['id' => 7]);

    expect($lines)->toBe([['amber', $level, 'Saved', ['id' => 7]]]);
})->with(['emergency', 'alert', 'critical', 'error', 'warning', 'notice', 'info', 'debug']);
