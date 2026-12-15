<?php

declare(strict_types=1);

namespace Scribe;

/**
 * A logging plugin, seen from the plugins that log: hands out a Logger for a
 * channel name.
 *
 * {@see LoggerRegistry} asks on every line, so an implementation that does any
 * work to make a Logger should keep the ones it has made.
 */
interface LoggerProvider
{
    /**
     * @param string $name Usually the name of the plugin that is logging
     */
    public function channel(string $name): Logger;
}
