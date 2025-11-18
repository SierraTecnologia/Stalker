<?php

namespace Stalker\Tests\Unit;

use Stalker\Services\StalkerService;
use Stalker\Tests\TestCase;

class StalkerServiceTest extends TestCase
{
    /** @test */
    public function it_can_be_instantiated(): void
    {
        $service = new StalkerService();

        $this->assertInstanceOf(StalkerService::class, $service);
    }

    /** @test */
    public function it_can_be_instantiated_with_config(): void
    {
        $config = ['key' => 'value'];
        $service = new StalkerService($config);

        $this->assertInstanceOf(StalkerService::class, $service);
    }
}
