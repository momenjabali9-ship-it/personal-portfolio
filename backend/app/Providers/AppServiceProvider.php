<?php

namespace App\Providers;

use App\Support\SiteSettings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(SiteSettings::class);
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        // "static" is true only while `site:export` writes the GitHub Pages copy, which uses relative links.
        View::composer('*', function ($view) {
            $static = $view->getData()['static'] ?? false;

            $view->with([
                'site' => $this->app->make(SiteSettings::class),
                'static' => $static,
                'image' => fn (string $file) => $static ? "Images/{$file}" : asset("images/{$file}"),
                'upload' => fn (string $file) => $static ? "uploads/{$file}" : asset("uploads/{$file}"),
            ]);
        });
    }
}
