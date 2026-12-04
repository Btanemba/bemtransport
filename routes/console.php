<?php

use App\Models\Person;
use App\Support\ProfilePhoto;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('photos:generate-thumbnails {--force : Rebuild existing thumbnails}', function () {
    $force = $this->option('force');
    $generated = 0;
    $skipped = 0;
    $failed = 0;

    Person::query()
        ->whereNotNull('profile_photo')
        ->where('profile_photo', '<>', '')
        ->select(['id', 'profile_photo'])
        ->chunkById(100, function ($people) use ($force, &$generated, &$skipped, &$failed) {
            foreach ($people as $person) {
                if (! $force && ProfilePhoto::hasThumbnail($person->profile_photo)) {
                    $skipped++;
                    continue;
                }

                if (ProfilePhoto::generateThumbnail($person->profile_photo, $force)) {
                    $generated++;
                } else {
                    $failed++;
                }
            }
        });

    $this->info("Generated: {$generated}; skipped: {$skipped}; failed: {$failed}.");

    return $failed > 0 ? 1 : 0;
})->purpose('Generate optimized private thumbnails for profile photos');
