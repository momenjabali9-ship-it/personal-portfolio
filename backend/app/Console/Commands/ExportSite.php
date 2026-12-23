<?php

namespace App\Console\Commands;

use App\Http\Controllers\HomeController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Writes the home page as plain files for GitHub Pages, which cannot run PHP.
 * Sign-in, lessons and the message form need the Laravel site itself.
 */
class ExportSite extends Command
{
    protected $signature = 'site:export {path? : Target folder, the repository root by default}';

    protected $description = 'Export the home page as a static site for GitHub Pages';

    public function handle(): int
    {
        $target = $this->argument('path') ?? dirname(base_path());
        $manifestPath = public_path('build/manifest.json');

        if (! File::exists($manifestPath)) {
            $this->error('Run "npm run build" first.');

            return self::FAILURE;
        }

        $manifest = File::json($manifestPath);
        $site = $target.'/site';
        File::ensureDirectoryExists($site);
        File::cleanDirectory($site);

        // Fonts sit next to the CSS file, so their links become relative.
        $css = str_replace('/build/assets/', './', File::get(public_path('build/'.$manifest['resources/css/app.css']['file'])));
        File::put($site.'/app.css', $css);
        File::copy(public_path('build/'.$manifest['resources/js/app.js']['file']), $site.'/app.js');

        foreach (File::glob(public_path('build/assets/*.woff2')) as $font) {
            File::copy($font, $site.'/'.basename($font));
        }

        if (File::isDirectory(public_path('uploads'))) {
            File::ensureDirectoryExists($target.'/uploads');
            foreach (File::files(public_path('uploads')) as $file) {
                File::copy($file->getPathname(), $target.'/uploads/'.$file->getFilename());
            }
        }

        File::put($target.'/index.html', view('home', HomeController::content() + ['static' => true, 'enrollments' => collect()])->render());
        $this->info('Exported to '.$target);

        return self::SUCCESS;
    }
}
