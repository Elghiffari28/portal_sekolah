<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register helpers file
        require_once app_path('Helpers/helpers.php');
    }

    public function boot(): void
    {
        // Set Carbon locale to Indonesian
        Carbon::setLocale('id');

        // Register Blade directive for active route
        Blade::directive('active', function ($route) {
            return "<?php echo request()->routeIs($route) ? 'active' : ''; ?>";
        });
    }
}
