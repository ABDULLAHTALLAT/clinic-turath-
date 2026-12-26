<?php

\Illuminate\Support\Facades\Artisan::command('demos:install', function () {
    $target = public_path('demos');
    $find = function () {
        foreach (['', '/*', '/*/*', '/*/*/*', '/*/*/*/*'] as $depth) {
            if ($hit = glob(base_path().$depth.'/manifest.json')) {
                foreach ($hit as $f) {
                    if (! str_contains($f, 'vendor') && str_contains(file_get_contents($f), '"demos/')) return dirname($f);
                }
            }
        }
    };

    if (! is_file("$target/manifest.json") && ! $find()) {
        $zips = array_merge(glob(base_path('clinic-demos*.zip')), glob(public_path('clinic-demos*.zip')));
        if (! $zips) {
            return $this->error('مش لاقي clinic-demos.zip. حطه هنا: '.base_path());
        }
        $zip = new \ZipArchive;
        $zip->open($zips[0]);
        $zip->extractTo(base_path());
        $zip->close();
    }

    if (! is_file("$target/manifest.json")) {
        \Illuminate\Support\Facades\File::copyDirectory($find(), $target);
    }

    $this->info(count(\App\Http\Controllers\SiteController::templates()).' قالب جاهز في '.$target);
})->purpose('تركيب قوالب الديمو');
