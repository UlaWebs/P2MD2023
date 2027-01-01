<?php

return [
    // Provider aplikasi. RouteServiceProvider & BroadcastServiceProvider
    // DIPERTAHANKAN dari struktur Laravel 10 (keputusan upgrade: tidak refactor
    // banyak controller yang merujuk RouteServiceProvider::HOME).
    App\Providers\AppServiceProvider::class,
    App\Providers\AuthServiceProvider::class,
    App\Providers\BroadcastServiceProvider::class,
    App\Providers\EventServiceProvider::class,
    App\Providers\RouteServiceProvider::class,
];
