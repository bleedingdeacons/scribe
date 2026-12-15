<?php

declare(strict_types=1);

namespace Scribe\Tests\Support;

use Scribe\HasLogger;

final class LogsOnItsOwnChannel
{
    use HasLogger;

    protected static function logChannel(): string
    {
        return 'amber';
    }
}
