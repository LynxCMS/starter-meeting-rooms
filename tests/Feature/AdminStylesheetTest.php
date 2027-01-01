<?php

declare(strict_types=1);

use App\Providers\RoomsServiceProvider;
use Illuminate\Support\Facades\Vite;

/*
 * The app's admin stylesheet (resources/css/admin.css), added to lynx-admin.stylesheets when the
 * provider boots. The Docker image caches the configuration, so boot runs again on top of it.
 */

beforeEach(function (): void {
    // The built stylesheet, even while a Vite dev server runs.
    Vite::useHotFile(storage_path('framework/testing/no-hot'));
    config(['lynx-admin.stylesheets' => []]);
});

it('links the stylesheet by path, so it keeps the page scheme behind a proxy', function (): void {
    (new RoomsServiceProvider(app()))->boot();

    expect(config('lynx-admin.stylesheets'))->toHaveCount(1)
        ->and(config('lynx-admin.stylesheets.0'))->toStartWith('/build/assets/admin-');
});

it('links the stylesheet once when the provider boots over a cached configuration', function (): void {
    (new RoomsServiceProvider(app()))->boot();
    (new RoomsServiceProvider(app()))->boot();

    expect(config('lynx-admin.stylesheets'))->toHaveCount(1);
});
