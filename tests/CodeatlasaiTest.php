<?php
/**
 * Tests for CodeAtlasAI
 */

use PHPUnit\Framework\TestCase;
use Codeatlasai\Codeatlasai;

class CodeatlasaiTest extends TestCase {
    private Codeatlasai $instance;

    protected function setUp(): void {
        $this->instance = new Codeatlasai(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Codeatlasai::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
