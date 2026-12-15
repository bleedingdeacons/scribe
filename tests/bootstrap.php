<?php

declare(strict_types=1);

/*
 * Test bootstrap for Scribe, loaded by Pest through phpunit.xml.
 *
 * Scribe is plain PHP and must stay so: it is used before WordPress has
 * finished loading. Nothing here stands in for WordPress, so a call to one of
 * its functions from src/ fails the specs.
 */

require_once __DIR__ . '/../vendor/autoload.php';
