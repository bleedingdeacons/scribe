<?php

declare(strict_types=1);

use Scribe\ErrorLogLogger;

covers(ErrorLogLogger::class);

it('keeps errors and worse', function (string $level) {
    (new ErrorLogLogger('amber'))->{$level}('Could not save');

    expect(errorLogLines($this->errorLogFile))->toBe(['[amber] ' . strtoupper($level) . ': Could not save']);
})->with(['emergency', 'alert', 'critical', 'error']);

it('drops everything below an error', function (string $level) {
    (new ErrorLogLogger('amber'))->{$level}('Saved');

    expect(errorLogLines($this->errorLogFile))->toBe([]);
})->with(['warning', 'notice', 'info', 'debug']);

it('says there was context without showing it', function () {
    (new ErrorLogLogger('amber'))->error('Could not save', ['email' => 'someone@example.org']);

    expect(errorLogLines($this->errorLogFile))->toBe(['[amber] ERROR: Could not save (context not shown)']);
});

it('keeps an entry on one line', function () {
    (new ErrorLogLogger('amber'))->error("Could not save\r\n[unity] ERROR: not a real entry");

    expect(errorLogLines($this->errorLogFile))->toBe(['[amber] ERROR: Could not save [unity] ERROR: not a real entry']);
});
