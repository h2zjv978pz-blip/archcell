<?php

namespace App\Providers;

use App\Repositories\StorageItemRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $repo = new StorageItemRepository();
        $gData['contactInfo'] = $repo->getContactInfo();
        $gData['siteSettings'] = $repo->getSiteSettings();

        View::share('gData', $gData);

        Paginator::useBootstrapFive();
    }
}
