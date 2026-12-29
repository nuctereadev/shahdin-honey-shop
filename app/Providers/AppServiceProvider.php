<?php

namespace App\Providers;

use App\Models\Link;
use App\Support\VercelRuntime;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\URL;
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
        if (VercelRuntime::isVercel()) {
            $proto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
            if ($proto === 'https' || str_starts_with((string) config('app.url'), 'https://')) {
                URL::forceScheme('https');
            }
        }

        View::composer(['partials.header', 'partials.drawer'], function ($view): void {
            $view->with('navLinks', $this->links('nav_main'));
            $view->with('drawerLinks', $this->links('nav_drawer'));
        });

        View::composer('partials.footer', function ($view): void {
            $view->with('footerQuick', $this->links('footer_quick'));
            $view->with('footerService', $this->links('footer_service'));
        });
    }

    private function links(string $group): Collection
    {
        try {
            return Link::active()->inGroup($group)->get();
        } catch (\Throwable) {
            return new Collection;
        }
    }
}
