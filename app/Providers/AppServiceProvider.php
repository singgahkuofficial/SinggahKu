<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (
            $this->app->environment('production') ||
            request()->header('x-forwarded-proto') === 'https' ||
            request()->server('HTTP_X_FORWARDED_PROTO') === 'https'
        ) {
            $_SERVER['HTTPS'] = 'on';
            URL::forceScheme('https');
        }

        Blade::directive('viteManifest', function ($expression) {
            return "<?php
                \$__viteEntries = (array) ({$expression});
                \$__manifestPath = public_path('build/manifest.json');
                if (file_exists(\$__manifestPath)) {
                    \$__manifest = json_decode(file_get_contents(\$__manifestPath), true) ?? [];
                    \$__printed = [];
                    foreach (\$__viteEntries as \$__entry) {
                        if (!isset(\$__manifest[\$__entry])) {
                            continue;
                        }
                        \$__item = \$__manifest[\$__entry];
                        foreach ((\$__item['css'] ?? []) as \$__css) {
                            \$__cssHref = '/build/' . ltrim(\$__css, '/');
                            if (!in_array(\$__cssHref, \$__printed, true)) {
                                \$__printed[] = \$__cssHref;
                                echo '<link rel=\"stylesheet\" href=\"' . \$__cssHref . '\">' . PHP_EOL;
                            }
                        }
                        if (!empty(\$__item['file'])) {
                            \$__file = ltrim(\$__item['file'], '/');
                            \$__href = '/build/' . \$__file;
                            if (!in_array(\$__href, \$__printed, true)) {
                                \$__printed[] = \$__href;
                                if (str_ends_with(\$__file, '.css')) {
                                    echo '<link rel=\"stylesheet\" href=\"' . \$__href . '\">' . PHP_EOL;
                                } else {
                                    echo '<script type=\"module\" src=\"' . \$__href . '\"></script>' . PHP_EOL;
                                }
                            }
                        }
                    }
                }
            ?>";
        });
    }
}