<?php

namespace Stalker\Tests\Unit;

use Stalker\Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Test that true is true.
     *
     * @return void
     */
    public function testExample(): void
    {
        $this->assertTrue(true);
    }

    /**
     * Test package can be instantiated.
     *
     * @return void
     */
    public function testPackageIsInstantiated(): void
    {
        $this->assertNotNull($this->app);
    }
}
