<?php

declare(strict_types=1);

use Foxws\Essentials\Configurables\AggressivePrefetching;
use Foxws\Essentials\Configurables\AutomaticallyEagerLoadRelationships;
use Foxws\Essentials\Configurables\EnforceMorphMap;
use Foxws\Essentials\Configurables\FakeSleep;
use Foxws\Essentials\Configurables\ForceHttpsScheme;
// use Foxws\Essentials\Configurables\ForceRootUrl;
use Foxws\Essentials\Configurables\ForceSecurePassword;
use Foxws\Essentials\Configurables\ImmutableDates;
use Foxws\Essentials\Configurables\ModelShouldBeStrict;
// use Foxws\Essentials\Configurables\ModelUnguard;
use Foxws\Essentials\Configurables\PreventStrayRequests;
// use Foxws\Essentials\Configurables\PreventStraySleeping;
use Foxws\Essentials\Configurables\ProhibitDestructiveCommands;
use Foxws\Essentials\Configurables\ResourceWithoutWrapping;

// use Foxws\Essentials\Configurables\SetTrustedProxies;

return [

    /*
    |--------------------------------------------------------------------------
    | Configurable Features
    |--------------------------------------------------------------------------
    |
    | This array contains a list of configurable features that can be enabled
    | or disabled in your application.
    | Each feature is represented by a class that implements the Configurable interface.
    | You can add or remove features from this array as needed, or set
    | ESSENTIALS_CONFIGURABLES to a comma-separated list of classes.
    |
    */

    'configurables' => env('ESSENTIALS_CONFIGURABLES', [
        AggressivePrefetching::class,
        AutomaticallyEagerLoadRelationships::class,
        EnforceMorphMap::class,
        FakeSleep::class,
        ForceHttpsScheme::class,
        // ForceRootUrl::class,
        ForceSecurePassword::class,
        ImmutableDates::class,
        ModelShouldBeStrict::class,
        // ModelUnguard::class,
        PreventStrayRequests::class,
        // PreventStraySleeping::class,
        ProhibitDestructiveCommands::class,
        ResourceWithoutWrapping::class,
        // SetTrustedProxies::class,
    ]),

    /*
    |--------------------------------------------------------------------------
    | Prefetch Route Entrypoints
    |--------------------------------------------------------------------------
    |
    | The frontend entrypoints whose assets AggressivePrefetching lists in a
    | cacheable route, e.g. 'resources/js/app.ts', instead of in the HTML of
    | every page. When empty, the list stays in the HTML.
    |
    */

    'prefetch_entrypoints' => [
        // 'resources/js/app.ts',
    ],

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | The proxies whose X-Forwarded-* headers are believed: addresses or
    | networks separated by commas, "private_ranges", or "*" for any.
    | "auto" is "*" on Laravel Cloud and "private_ranges" elsewhere.
    | When empty, the proxies set in bootstrap/app.php are left alone. Only
    | applied once SetTrustedProxies is added to the configurables above.
    |
    */

    'trusted_proxies' => env('TRUSTED_PROXIES'),

    /*
    |--------------------------------------------------------------------------
    | Model Morph Map
    |--------------------------------------------------------------------------
    |
    | This array defines the morph map for your Eloquent models.
    | The morph map allows you to customize the names used for polymorphic relationships.
    |
    */

    'morph_map' => [
        // 'user' => Domain\Users\Models\User::class,
        // 'post' => Domain\Posts\Models\Post::class,
    ],

];
