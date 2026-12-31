<?php

declare(strict_types=1);

use Behat\Config\Config;
use Behat\Config\Formatter\JUnitFormatter;
use Behat\Config\Formatter\PrettyFormatter;
use Behat\Config\Profile;
use Behat\Config\Suite;
use LSTelegramNotify\Tests\Integration\Context\PluginSettingsApiContext;

return (new Config())
    ->withProfile((new Profile('default'))
        ->withSuite((new Suite('default'))
            ->withContexts(PluginSettingsApiContext::class)
            ->withPaths('%paths.base%/features'))
        ->withFormatter(new PrettyFormatter()))
    ->withProfile((new Profile('junit'))
        ->withFormatter((new JUnitFormatter())->withOutputPath('%paths.base%/output')));
