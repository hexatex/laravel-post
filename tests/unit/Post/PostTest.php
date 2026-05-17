<?php

namespace Hexatex\LaravelPost\Tests\Unit\Post;

use Hexatex\LaravelImage\Image\Image;
use Hexatex\LaravelMetadata\Metadata\Metadata;
use Hexatex\LaravelPost\Factories\PostFactory;
use Hexatex\LaravelPost\Post\Contracts\Postgable;
use Hexatex\LaravelPost\Post\Post;
use Hexatex\LaravelPost\PostgedItem\PostgedItem;
use Hexatex\LaravelPost\Tests\TestCase;
use Hexatex\LaravelUser\User\User;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use \Mockery;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function testPostTableExists()
    {
        // Act & Assert
        $this->assertTrue(Schema::hasTable('posts'));
    }

    public function testPostTableExistsWithCorrectColumns()
    {
        // Act
        $tableColumns = Schema::getColumnListing('posts');

        // Assert
        $expectedColumns = ['id', 'title', 'body', 'created_at', 'updated_at', 'main_image_id', 'published', 'published_at', 'author_type', 'author_id'];
        foreach ($expectedColumns as $column) {
            $this->assertContains($column, $tableColumns);
        }
    }

    public function testFillableAttributes()
    {
        // Arrange
        $post = new Post();

        // Act
        $fillableAttributes = $post->getFillable();

        // Assert
        $expectedFillable = ['title', 'body'];
        $this->assertEquals($expectedFillable, $fillableAttributes);
    }

    public function testCastsAttributes()
    {
        // Arrange
        $post = new Post();

        // Act
        $castsAttributes = $post->getCasts();

        // Assert
        $expectedCasts = [
            'published' => 'boolean',
            'published_at' => 'datetime',
        ];
        $this->assertEquals($expectedCasts, $castsAttributes);
    }

    public function testImagesRelation()
    {
        // Arrange
        $post = new Post();

        // Act
        $relation = $post->images();

        // Assert
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\MorphToMany::class, $relation);
        $this->assertInstanceOf(Image::class, $relation->getRelated());
        $this->assertEquals('imageable_type', $relation->getMorphType());
    }

    public function testAuthorRelation()
    {
        // Arrange
        $post = new Post();

        // Act
        $relation = $post->author();

        // Assert
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\MorphTo::class, $relation);
    }

    public function testMainImageRelation()
    {
        // Arrange
        $post = new Post();

        // Act
        $relation = $post->mainImage();

        // Assert
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(Image::class, $relation->getRelated());
    }

   public function testCreatePost()
    {
        // Arrange
        $fill = [
            'title' => 'test-post',
            'body' => 'test-post body',
        ];
        $post = $this->makePost($fill);

        // Act
        $post->save();

        // Assert
        $this->assertNotNull($post);
        $this->assertInstanceOf(Post::class, $post);
        $this->assertEquals('test-post', $post->title);
        $this->assertEquals('test-post body', $post->body);
        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function testUpdatePost()
    {
        // Arrange
        $fill =[
            'title' => 'test-post',
            'body' => 'test-post body',
        ];
        $post = $this->makePost($fill);
        $post->save();

        $updatedData = [
            'title' => 'updated-post',
            'body' => 'updated-post body',
        ];

        // Act
        $post->update($updatedData);

        // Assert
        $this->assertEquals('updated-post', $post->fresh()->title);
        $this->assertEquals('updated-post body', $post->fresh()->body);
        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function testDeletePost()
    {
        // Arrange
        $fill = [
            'title' => 'post-to-be-deleted',
            'body' => 'post-to-be-deleted body',
        ];
        $post = $this->makePost($fill);
        $post->save();

        // Act
        $post->delete();

        // Assert
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    /*
     * Protected Methods
     */
    protected function makePost(array $fill = [])
    {
        $author = new User;
        $author->id = 12345;

        $metadata = new Metadata;
        $metadata->save();

        $post = new Post($fill);
        $post->author()->associate($author);
        $post->metadata()->associate($metadata);

        return $post;
    }
}
