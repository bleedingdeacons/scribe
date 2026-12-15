<?php

declare(strict_types=1);

use Scribe\HasLogger;
use Scribe\LoggerRegistry;
use Scribe\Tests\Support\LogsAsItself;
use Scribe\Tests\Support\LogsOnItsOwnChannel;
use Scribe\Tests\Support\RecordingProvider;

covers(HasLogger::class);

it('writes each level on the channel the class names', function (string $level) {
    $logger = new RecordingProvider();
    LoggerRegistry::bind($logger);

    LogsOnItsOwnChannel::{'log' . ucfirst($level)}('Message', ['id' => 7]);

    expect($logger->lines)->toBe([['amber', $level, 'Message', ['id' => 7]]]);
})->with(['emergency', 'alert', 'critical', 'error', 'warning', 'notice', 'info', 'debug']);

it('names the channel after the class unless told otherwise', function () {
    $logger = new RecordingProvider();
    LoggerRegistry::bind($logger);

    LogsAsItself::logInfo('Message');

    expect($logger->lines[0][0])->toBe('logsasitself');
});

it('moves to a logger attached after its first line', function () {
    LogsOnItsOwnChannel::logError('Early');

    $logger = new RecordingProvider();
    LoggerRegistry::bind($logger);
    LogsOnItsOwnChannel::logError('Late');

    expect(errorLogLines($this->errorLogFile))->toBe(['[amber] ERROR: Early'])
        ->and($logger->lines)->toBe([['amber', 'error', 'Late', []]]);
});
