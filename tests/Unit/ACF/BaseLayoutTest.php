<?php

namespace Starship\Tests\Unit\ACF;

use PHPUnit\Framework\TestCase;
use Starship\ACF\Layouts\BaseLayout;

class BaseLayoutTest extends TestCase
{
    private BaseLayout $layout;
    private array $layoutData;

    protected function setUp(): void
    {
        $this->layoutData = [
            'acf_fc_layout' => 'hero_block',
            'title'         => 'Hello World',
        ];
        $this->layout = new BaseLayout($this->layoutData, 0);
    }

    public function testGetLayoutReturnsLayoutArray(): void
    {
        $this->assertSame($this->layoutData, $this->layout->getLayout());
    }

    public function testGetIndexReturnsCorrectIndex(): void
    {
        $this->assertSame(0, $this->layout->getIndex());
    }

    public function testGetLayoutNameReturnsAcfFcLayout(): void
    {
        $this->assertSame('hero_block', $this->layout->getLayoutName());
    }

    public function testLayoutConstant(): void
    {
        $this->assertSame('default', BaseLayout::LAYOUT);
    }

    public function testDifferentIndex(): void
    {
        $layout = new BaseLayout($this->layoutData, 5);
        $this->assertSame(5, $layout->getIndex());
    }
}
