<?php

namespace Wander\Framework\Tests;

use PHPUnit\Framework\TestCase;
use Wander\Framework\Session\Session;

class SessionTest extends TestCase
{
    public function test_flash_messages(): void
    {
        $session = new Session();
        $session->setFlash('success', 'Успешно!');
        $session->setFlash('error', 'Ошибка!');
        $this->assertTrue($session->hasFlash('success'));
        $this->assertTrue($session->hasFlash('error'));
        $this->assertFalse($session->hasFlash('warning'));
        $this->assertEquals(['Успешно!'], $session->getFlash('success'));
        $this->assertEquals(['Ошибка!'], $session->getFlash('error'));
    }
}