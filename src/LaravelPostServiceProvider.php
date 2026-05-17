<?php

namespace Hexatex\LaravelPost;

use Hexatex\LaravelComment\CommentableModels;
use Hexatex\LaravelMenu\MenuItemableModels;
use Hexatex\LaravelPost\Post\Builders\Builder;
use Hexatex\LaravelPost\Post\Builders\BuilderFactory;
use Hexatex\LaravelPost\Post\Builders\DefaultBuilder;
use Hexatex\LaravelPost\Post\Builders\DefaultBuilderFactory;
use Hexatex\LaravelPost\Post\Contracts\Post;
use Hexatex\LaravelPost\Post\Contracts\PostRepository;
use Hexatex\LaravelPost\Post\Contracts\PostService;
use Hexatex\LaravelPost\Post\Post as ConcretePost;
use Hexatex\LaravelPost\Post\PostRepository as ConcretePostRepository;
use Hexatex\LaravelPost\Post\PostService as ConcretePostService;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class LaravelPostServiceProvider extends ServiceProvider
{
    /**
     * Perform post-registration booting of services.
     *
     * @return void
     */
    public function boot(): void
    {
        Relation::enforceMorphMap(['post' => ConcretePost::class]);
        Route::macro('bindPostModel', function () {
            Route::model('post', ConcretePost::class);
        });

        // todo: routes, migrations, views, lang, publishes and everything else you see in this file.

        // $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'hexatex');
        // $this->loadViewsFrom(__DIR__.'/../resources/views', 'hexatex');
        $this->loadRoutesFrom(__DIR__.'/../routes/post.php');

        // Publishing is only necessary when using the CLI.
        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
            $this->bootForConsole();
        }
    }

    /**
     * Register any package services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/post.php', 'post');
        $this->app->bind(Builder::class, DefaultBuilder::class);
        $this->app->bind(BuilderFactory::class, DefaultBuilderFactory::class);
        $this->app->bind(Post::class, ConcretePost::class);
        $this->app->bind(PostRepository::class, ConcretePostRepository::class);
        $this->app->bind(PostService::class, ConcretePostService::class);

        CommentableModels::register(ConcretePost::class);
        MenuItemableModels::register(ConcretePost::class);
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [
            Builder::class,
            BuilderFactory::class,
            Post::class,
            PostRepository::class,
            PostService::class,
        ];
    }

    /**
     * Console-specific booting.
     *
     * @return void
     */
    protected function bootForConsole(): void
    {
        // Publishing the configuration file.
        $this->publishes([
            __DIR__.'/../config/post.php' => config_path('post.php'),
        ], 'laravel-post.config');

        // Publishing the views.
        /*$this->publishes([
            __DIR__.'/../resources/views' => base_path('resources/views/vendor/hexatex'),
        ], 'laravel-post.views');*/

        // Publishing assets.
        /*$this->publishes([
            __DIR__.'/../resources/assets' => public_path('vendor/hexatex'),
        ], 'laravel-post.assets');*/

        // Publishing the translation files.
        /*$this->publishes([
            __DIR__.'/../resources/lang' => resource_path('lang/vendor/hexatex'),
        ], 'laravel-post.lang');*/

        // Registering package commands.
        // $this->commands([]);
    }
}
