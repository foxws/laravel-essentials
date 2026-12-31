<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;

beforeEach(function () {
    File::ensureDirectoryExists(public_path('prefetch-build'));
    File::put(public_path('prefetch-build/manifest.json'), (string) json_encode([
        'resources/js/app.ts' => ['src' => 'resources/js/app.ts', 'file' => 'assets/app.js', 'isEntry' => true, 'dynamicImports' => ['resources/js/page.ts']],
        'resources/js/page.ts' => ['src' => 'resources/js/page.ts', 'file' => 'assets/page.js'],
    ]));
});

afterEach(function () {
    File::deleteDirectory(public_path('prefetch-build'));
});

it('keeps the assets to prefetch in the html by default', function () {
    expect(Route::has('vite.prefetch'))->toBeFalse()
        ->and((string) Vite::withEntryPoints(['resources/js/app.ts'])->useBuildDirectory('prefetch-build')->toHtml())
        ->toContain('page.js');
});

it('serves the assets to prefetch from a route for the configured entrypoints', function (string|array $entrypoints) {
    $this->bootConfig = ['essentials.prefetch_entrypoints' => $entrypoints];
    $this->refreshApplication();

    $html = Vite::withEntryPoints(['resources/js/app.ts'])->useBuildDirectory('prefetch-build')->toHtml();

    expect($html)->not->toContain('page.js')->toContain('_vite');

    $url = URL::signedRoute('vite.prefetch', [
        'entrypoints' => (array) $entrypoints,
        'build' => 'prefetch-build',
        'v' => Vite::manifestHash('prefetch-build'),
    ]);

    $this->get($url)
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.href', asset('prefetch-build/assets/page.js'));
})->with([
    'a list' => [['resources/js/app.ts']],
    'a single entrypoint' => ['resources/js/app.ts'],
]);
