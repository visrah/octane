<?php

namespace Laravel\Octane\Tests;

use Laravel\Octane\OctaneServiceProvider;

class OctaneServiceProviderTest extends TestCase
{
    public function test_listener_instances_are_only_shared_under_octane()
    {
        [$app] = $this->createOctaneContext([]);

        $provider = new class($app) extends OctaneServiceProvider
        {
            public function underOctane(): bool
            {
                return $this->runningUnderOctane();
            }
        };

        $previous = [$_ENV['LARAVEL_OCTANE'] ?? null, $_SERVER['LARAVEL_OCTANE'] ?? null];

        try {
            unset($_ENV['LARAVEL_OCTANE'], $_SERVER['LARAVEL_OCTANE']);
            $this->assertFalse($provider->underOctane());

            $_ENV['LARAVEL_OCTANE'] = $_SERVER['LARAVEL_OCTANE'] = '1';
            $this->assertTrue($provider->underOctane());

            $_ENV['LARAVEL_OCTANE'] = $_SERVER['LARAVEL_OCTANE'] = '0';
            $this->assertFalse($provider->underOctane());
        } finally {
            foreach (['_ENV', '_SERVER'] as $i => $global) {
                if ($previous[$i] === null) {
                    unset($GLOBALS[$global]['LARAVEL_OCTANE']);
                } else {
                    $GLOBALS[$global]['LARAVEL_OCTANE'] = $previous[$i];
                }
            }
        }
    }
}
