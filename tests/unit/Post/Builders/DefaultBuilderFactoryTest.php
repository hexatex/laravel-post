<?php

namespace Hexatex\LaravelPost\Tests\Unit\Post\Builders;

use Hexatex\LaravelPost\Post\Builders\DefaultBuilder;
use Hexatex\LaravelPost\Post\Builders\DefaultBuilderFactory;
use Hexatex\LaravelPost\Factories\PostFactory;
use Hexatex\LaravelPost\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DefaultBuilderFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function testCreate()
    {
        // Arrange
        $fill = PostFactory::new()->make()->toArray();
        $post = PostFactory::new()->make();

        $builderFactory = new DefaultBuilderFactory();

        // Act
        $resizer = $builderFactory->create($fill, $post);

        // Assert
        $this->assertInstanceOf(DefaultBuilder::class, $resizer);
    }
}
