<?php

declare(strict_types=1);

namespace Tests\Core;

use App\Core\Router;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
	    parent::setUp();
        $this->router = new Router();
    }
    
    public function testCallsTheMatchingHandler(): void
    {
        $called = false;

        $this->router->get('/', function () use (&$called): void {
            $called = true; 
        });

        $result = $this->router->dispatch('GET', '/');

        $this->assertTrue($result);
        $this->assertTrue($called);
    }

    public function testReturnsFalseForAnUnknownPath(): void
    {
        $result = $this->router->dispatch('GET', '/example');

        $this->assertFalse($result);
    }

    public function testPostDoesNotTriggerAGetRoute(): void
    {
        // TODO: register a GET route, dispatch it as POST,
        //       assert that the result is false and the handler was NOT called
        $called = false;

        $this->router->get('/', function () use (&$called): void {
            $called = true; 
        });

        $result = $this->router->dispatch('POST', '/');

        $this->assertFalse($result);
        $this->assertFalse($called);
    }
}
