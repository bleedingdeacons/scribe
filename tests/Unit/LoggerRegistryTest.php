<?php

declare(strict_types=1);

use Scribe\ErrorLogLogger;
use Scribe\LoggerRegistry;
use Scribe\Tests\Support\RecordingProvider;

covers(LoggerRegistry::class);

it('answers with the PHP error log when no logger is attached', function () {
    expect(LoggerRegistry::isBound())->toBeFalse()
        ->and(LoggerRegistry::channel('amber'))->toBeInstanceOf(ErrorLogLogger::class);
});

it('uses the logger that is attached', function () {
    $logger = new RecordingProvider();
    LoggerRegistry::bind($logger);

    LoggerRegistry::channel('amber')->error('Could not save', ['id' => 7]);

    expect(LoggerRegistry::isBound())->toBeTrue()
        ->and($logger->lines)->toBe([['amber', 'error', 'Could not save', ['id' => 7]]])
        ->and(errorLogLines($this->errorLogFile))->toBe([]);
});

it('uses the default logger when no other is attached', function () {
    $default = new RecordingProvider();
    LoggerRegistry::bindDefault($default);

    LoggerRegistry::channel('amber')->info('Saved');

    expect(LoggerRegistry::isBound())->toBeTrue()
        ->and($default->lines)->toHaveCount(1);
});

it('prefers another logger to the default, whichever attached first', function (bool $defaultFirst) {
    $default = new RecordingProvider();
    $other = new RecordingProvider();

    if ($defaultFirst) {
        LoggerRegistry::bindDefault($default);
        LoggerRegistry::bind($other);
    } else {
        LoggerRegistry::bind($other);
        LoggerRegistry::bindDefault($default);
    }

    LoggerRegistry::channel('amber')->info('Saved');

    expect($other->lines)->toHaveCount(1)
        ->and($default->lines)->toBe([]);
})->with(['the default first' => true, 'the other first' => false]);

it('uses the last of two loggers attached the same way', function () {
    $first = new RecordingProvider();
    $second = new RecordingProvider();
    LoggerRegistry::bind($first);
    LoggerRegistry::bind($second);

    LoggerRegistry::channel('amber')->info('Saved');

    expect($first->lines)->toBe([])
        ->and($second->lines)->toHaveCount(1);
});

it('forgets every logger when cleared', function () {
    LoggerRegistry::bind(new RecordingProvider());
    LoggerRegistry::bindDefault(new RecordingProvider());

    LoggerRegistry::clear();

    expect(LoggerRegistry::isBound())->toBeFalse();
});
