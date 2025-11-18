<?php

namespace Stalker\Tests\Feature;

use Stalker\Tests\TestCase;

class StalkerProviderTest extends TestCase
{
    /** @test */
    public function it_registers_stalker_singleton(): void
    {
        $this->assertTrue($this->app->bound('stalker'));
    }

    /** @test */
    public function it_registers_file_service_binding(): void
    {
        $this->assertTrue($this->app->bound('FileService'));
    }
}
