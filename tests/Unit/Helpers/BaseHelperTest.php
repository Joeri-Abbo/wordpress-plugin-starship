<?php

namespace Starship\Tests\Unit\Helpers;

use PHPUnit\Framework\TestCase;
use Starship\Helpers\BaseHelper;

class BaseHelperTest extends TestCase
{
    public function testUnsetValueOfArrayRemovesMatchingValue(): void
    {
        $result = BaseHelper::unsetValueOfArray('b', ['a', 'b', 'c']);
        $this->assertNotContains('b', $result);
        $this->assertContains('a', $result);
        $this->assertContains('c', $result);
    }

    public function testUnsetValueOfArrayReturnsUnchangedWhenValueMissing(): void
    {
        $input = ['a', 'b', 'c'];
        $result = BaseHelper::unsetValueOfArray('z', $input);
        $this->assertSame($input, $result);
    }

    public function testUnsetValueOfArrayHandlesEmptyArray(): void
    {
        $result = BaseHelper::unsetValueOfArray('a', []);
        $this->assertSame([], $result);
    }

    public function testStripPartOfArrayValueRemovesSuffix(): void
    {
        $result = BaseHelper::stripPartOfArrayValue('.php', ['Foo.php', 'Bar.php']);
        $this->assertSame(['Foo', 'Bar'], $result);
    }

    public function testStripPartOfArrayValueReindexesArray(): void
    {
        $result = BaseHelper::stripPartOfArrayValue('.php', ['Foo.php', 'Bar.php', 'Baz.php']);
        $this->assertArrayHasKey(0, $result);
        $this->assertArrayHasKey(1, $result);
        $this->assertArrayHasKey(2, $result);
    }

    public function testStripPartOfArrayValueWithNoMatch(): void
    {
        $input = ['Foo', 'Bar'];
        $result = BaseHelper::stripPartOfArrayValue('.php', $input);
        $this->assertSame($input, $result);
    }

    public function testGetClassesReturnsEmptyArrayWhenNoClassesExist(): void
    {
        $result = BaseHelper::getClasses('NonExistent\\Namespace\\', ['FakeClass']);
        $this->assertSame([], $result);
    }
}
