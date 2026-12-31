<?php

declare(strict_types=1);

namespace Foxws\Essentials\Tests;

use Foxws\Essentials\EssentialsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\Csp\CspServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * Config to set before the providers boot. Call refreshApplication() after changing it.
     *
     * @var array<string, mixed>
     */
    public array $bootConfig = [];

    protected function defineEnvironment($app): void
    {
        $app['config']->set($this->bootConfig);
    }

    protected function getPackageProviders($app): array
    {
        return [
            EssentialsServiceProvider::class,
            CspServiceProvider::class,
        ];
    }
}
