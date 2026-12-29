<?php

namespace Coreplex\Bridge\Tests;

class JavascriptTest extends BaseTest
{
    public function testJavascriptSharerImplementsContract(): void
    {
        $javascript = $this->javascript();

        $this->assertInstanceOf('Coreplex\\Bridge\\Contracts\\Javascript', $javascript);
    }

    public function testShareMethodReturnsJavascriptInstance(): void
    {
        $javascript = $this->javascript();

        $this->assertInstanceOf('Coreplex\\Bridge\\Contracts\\Javascript', $javascript->share('foo', 'bar'));
    }

    public function testShareMethodAcceptsArrayAndKeyValue(): void
    {
        $javascript = $this->javascript();

        $this->assertInstanceOf('Coreplex\\Bridge\\Contracts\\Javascript', $javascript->share('foo', 'bar'));
        $this->assertInstanceOf('Coreplex\\Bridge\\Contracts\\Javascript', $javascript->share(['foo' => 'bar']));
    }

    public function testRenderSharedDataRendersCorrectly(): void
    {
        $javascript = $this->javascript();
        $javascript->share('foo', 'bar');

        $this->assertIsString($javascript->renderSharedData());
        $this->assertStringContainsString('script', $javascript->renderSharedData());
        $this->assertStringContainsString('foo', $javascript->renderSharedData());
    }

    public function testShareMethodCanBeChained(): void
    {
        $javascript = $this->javascript();
        $javascript->share('foo', 'bar')->share('baz', 'qux');

        $this->assertStringContainsString('foo', $javascript->renderSharedData());
        $this->assertStringContainsString('baz', $javascript->renderSharedData());
    }

    public function testShareMethodCanAcceptArray(): void
    {
        $javascript = $this->javascript();
        $javascript->share(['foo' => 'bar', 'baz' => 'qux']);

        $this->assertStringContainsString('foo', $javascript->renderSharedData());
        $this->assertStringContainsString('baz', $javascript->renderSharedData());
    }
}
